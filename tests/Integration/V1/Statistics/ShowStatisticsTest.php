<?php

use App\Jobs\V1\SendQuizResultsJob;
use App\Models\Attempt;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;

require_once __DIR__.'/../Support.php';

test('returns 401 for statistics without authentication', function () {
    $this->getJson('/api/v1/users/me/statistics')->assertUnauthorized();
});

test('returns zero counts and a null average without attempts', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/v1/users/me/statistics')->assertOk()->assertJsonPath('data.total_attempts', 0)
        ->assertJsonPath('data.completed_attempts', 0)->assertJsonPath('data.average_percentage', null);
});

test('counts all own attempts and averages only completed attempts', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $perfect = Attempt::factory()->for($user)->for($quiz)->create();
    $half = Attempt::factory()->for($user)->for($quiz)->create();
    Attempt::factory()->for($user)->for($quiz)->create();
    Attempt::factory()->for($quiz)->create();
    Queue::fake([SendQuizResultsJob::class]);
    $this->postJson("/api/v1/attempts/{$perfect->id}/submit", ['answers' => quizAnswers($quiz)])->assertOk();
    $answers = quizAnswers($quiz);
    $answers[1]['option_id'] = $quiz->questions[1]->options->firstWhere('is_correct', false)->id;
    $this->postJson("/api/v1/attempts/{$half->id}/submit", ['answers' => $answers])->assertOk();

    $this->getJson('/api/v1/users/me/statistics')->assertOk()->assertJsonPath('data.total_attempts', 3)
        ->assertJsonPath('data.completed_attempts', 2)->assertJsonPath('data.average_percentage', 75);

    Queue::assertPushed(SendQuizResultsJob::class, 2);
});
