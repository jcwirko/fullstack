<?php

use App\Jobs\V1\SendQuizResultsJob;
use App\Models\Attempt;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;

require_once __DIR__.'/../Support.php';

test('returns 401 for attempt details without authentication', function () {
    $this->getJson('/api/v1/attempts/1')->assertUnauthorized();
});

test('shows an in progress attempt without the answer key', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $attempt = Attempt::factory()->for($user)->for(quizFixture())->create();

    $response = $this->getJson("/api/v1/attempts/{$attempt->id}");

    $response->assertOk()->assertJsonPath('data.status', 'in_progress')->assertJsonPath('data.percentage', null);
    assertNoAnswerKey($response->json());
});

test('shows persisted completed results', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $attempt = Attempt::factory()->for($user)->for($quiz)->create();
    Queue::fake([SendQuizResultsJob::class]);
    $this->postJson("/api/v1/attempts/{$attempt->id}/submit", ['answers' => quizAnswers($quiz)])->assertOk();

    $this->getJson("/api/v1/attempts/{$attempt->id}")->assertOk()->assertJsonPath('data.percentage', 100)
        ->assertJsonPath('data.answers.0.is_correct', true)->assertJsonPath('data.answers.0.explanation', 'Explanation 0');

    Queue::assertPushed(SendQuizResultsJob::class, 1);
});

test('returns 403 for another users attempt details', function () {
    Sanctum::actingAs(User::factory()->create());
    $attempt = Attempt::factory()->for(quizFixture())->create();

    $this->getJson("/api/v1/attempts/{$attempt->id}")->assertForbidden();
});

test('returns 404 for a missing attempt', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/v1/attempts/99999')->assertNotFound();
});
