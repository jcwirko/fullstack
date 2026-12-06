<?php

use App\Jobs\V1\SendQuizResultsJob;
use App\Models\Attempt;
use App\Models\QuizResultNotification;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;

require_once __DIR__.'/../Support.php';

test('returns 401 for submission without authentication', function () {
    $this->postJson('/api/v1/attempts/1/submit', [])->assertUnauthorized();
});

test('scores an attempt and persists completed results with one pending notification', function () {
    $this->freezeTime();
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture(5);
    $attempt = Attempt::factory()->for($user)->for($quiz)->create();
    $answers = quizAnswers($quiz);
    $answers[4]['option_id'] = $quiz->questions[4]->options->firstWhere('is_correct', false)->id;
    Queue::fake([SendQuizResultsJob::class]);

    $response = $this->postJson("/api/v1/attempts/{$attempt->id}/submit", ['answers' => $answers]);

    $response->assertOk()->assertJsonPath('data.status', 'completed')->assertJsonPath('data.correct_count', 4)
        ->assertJsonPath('data.total', 5)->assertJsonPath('data.percentage', 80)
        ->assertJsonPath('data.performance_message', 'Excellent')->assertJsonCount(5, 'data.answers')
        ->assertJsonPath('data.answers.4.is_correct', false)->assertJsonPath('data.answers.4.explanation', 'Explanation 4')
        ->assertJsonPath('data.answers.4.correct_option.text', 'Correct answer');
    $this->assertDatabaseHas('attempts', ['id' => $attempt->id, 'status' => 'completed', 'correct_count' => 4, 'total' => 5, 'percentage' => 80]);
    $this->assertDatabaseCount('attempt_answers', 5);
    $this->assertDatabaseHas('quiz_result_notifications', ['attempt_id' => $attempt->id, 'status' => 'pending']);
    Queue::assertPushed(SendQuizResultsJob::class, 1);
});

test('returns 409 for a second submission without replacing prior answers', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $attempt = Attempt::factory()->for($user)->for($quiz)->create();
    Queue::fake([SendQuizResultsJob::class]);
    $payload = ['answers' => quizAnswers($quiz)];
    $this->postJson("/api/v1/attempts/{$attempt->id}/submit", $payload)->assertOk();

    $this->postJson("/api/v1/attempts/{$attempt->id}/submit", $payload)->assertConflict();

    $this->assertDatabaseCount('attempt_answers', 2);
    $this->assertDatabaseCount('quiz_result_notifications', 1);
    Queue::assertPushed(SendQuizResultsJob::class, 1);
});

test('returns 403 when submitting another users attempt', function () {
    Sanctum::actingAs(User::factory()->create());
    $quiz = quizFixture();
    $attempt = Attempt::factory()->for($quiz)->create();

    $this->postJson("/api/v1/attempts/{$attempt->id}/submit", ['answers' => quizAnswers($quiz)])->assertForbidden();

    $this->assertDatabaseCount('attempt_answers', 0);
    $this->assertDatabaseCount('quiz_result_notifications', 0);
});

test('returns 404 when submitting a missing attempt', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/v1/attempts/99999/submit', ['answers' => []])->assertNotFound();
});

test('rejects incomplete or duplicate answers without completing an attempt', function (string $case) {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $attempt = Attempt::factory()->for($user)->for($quiz)->create();
    $answers = quizAnswers($quiz);
    if ($case === 'missing') {
        array_pop($answers);
    } else {
        $answers[1] = $answers[0];
    }

    $this->postJson("/api/v1/attempts/{$attempt->id}/submit", ['answers' => $answers])->assertUnprocessable();

    $this->assertDatabaseHas('attempts', ['id' => $attempt->id, 'status' => 'in_progress']);
    $this->assertDatabaseCount('attempt_answers', 0);
    $this->assertDatabaseCount('quiz_result_notifications', 0);
})->with(['missing', 'duplicate']);

test('rejects an option belonging to a different question', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $attempt = Attempt::factory()->for($user)->for($quiz)->create();
    $answers = quizAnswers($quiz);
    $answers[0]['option_id'] = $answers[1]['option_id'];

    $this->postJson("/api/v1/attempts/{$attempt->id}/submit", ['answers' => $answers])->assertUnprocessable();

    $this->assertDatabaseCount('attempt_answers', 0);
});

test('rejects a question belonging to a different quiz', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $otherQuiz = quizFixture();
    $attempt = Attempt::factory()->for($user)->for($quiz)->create();
    $answers = quizAnswers($quiz);
    $answers[0] = quizAnswers($otherQuiz)[0];

    $this->postJson("/api/v1/attempts/{$attempt->id}/submit", ['answers' => $answers])->assertUnprocessable();

    $this->assertDatabaseCount('attempt_answers', 0);
});

test('rolls back completion and answers when result persistence fails', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $attempt = Attempt::factory()->for($quiz)->for($user)->create();
    QuizResultNotification::creating(function (): void {
        throw new RuntimeException('Simulated notification record failure');
    });
    Queue::fake([SendQuizResultsJob::class]);
    try {
        $this->postJson("/api/v1/attempts/{$attempt->id}/submit", ['answers' => quizAnswers($quiz)])->assertStatus(500);
        $this->assertDatabaseHas('attempts', ['id' => $attempt->id, 'status' => 'in_progress', 'correct_count' => null]);
        $this->assertDatabaseCount('attempt_answers', 0);
        $this->assertDatabaseCount('quiz_result_notifications', 0);
        Queue::assertNothingPushed();
    } finally {
        QuizResultNotification::flushEventListeners();
    }
});
