<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;

require_once __DIR__.'/../Support.php';

test('returns 401 for quiz details without authentication', function () {
    $this->getJson('/api/v1/quizzes/1')->assertUnauthorized();
});

test('shows questions and options without correct answers or explanations', function () {
    Sanctum::actingAs(User::factory()->create());
    $quiz = quizFixture();

    $response = $this->getJson("/api/v1/quizzes/{$quiz->id}");

    $response->assertOk()->assertJsonPath('data.id', $quiz->id)->assertJsonCount(2, 'data.questions')
        ->assertJsonStructure(['data' => ['id', 'title', 'questions' => [['id', 'text', 'options' => [['id', 'text']]]]]]);
    assertNoAnswerKey($response->json());
});

test('returns 404 for a missing quiz', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/v1/quizzes/99999')->assertNotFound();
});
