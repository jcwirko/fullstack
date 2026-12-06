<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;

require_once __DIR__.'/../Support.php';

test('returns 401 for starting an attempt without authentication', function () {
    $this->postJson('/api/v1/quizzes/1/attempts')->assertUnauthorized();
});

test('starts an attempt for the authenticated user without exposing the answer key', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();

    $response = $this->postJson("/api/v1/quizzes/{$quiz->id}/attempts", ['user_id' => $other->id, 'status' => 'completed']);

    $response->assertCreated()->assertJsonPath('data.status', 'in_progress')->assertJsonPath('data.quiz.id', $quiz->id)
        ->assertJsonPath('data.completed_at', null)->assertJsonPath('data.percentage', null);
    assertNoAnswerKey($response->json());
    $this->assertDatabaseHas('attempts', ['id' => $response->json('data.id'), 'user_id' => $user->id, 'quiz_id' => $quiz->id, 'status' => 'in_progress']);
});

test('creates a separate attempt for every retake', function () {
    Sanctum::actingAs(User::factory()->create());
    $quiz = quizFixture();

    $first = $this->postJson("/api/v1/quizzes/{$quiz->id}/attempts")->assertCreated();
    $second = $this->postJson("/api/v1/quizzes/{$quiz->id}/attempts")->assertCreated();

    expect($second->json('data.id'))->not->toBe($first->json('data.id'));
    $this->assertDatabaseCount('attempts', 2);
});

test('returns 404 when starting an attempt for a missing quiz', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/v1/quizzes/99999/attempts')->assertNotFound();
});
