<?php

use App\Models\Quiz;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

require_once __DIR__.'/../Support.php';

test('returns 401 for quiz listing without authentication', function () {
    $this->getJson('/api/v1/quizzes')->assertUnauthorized();
});

test('lists quizzes with pagination and no answer key', function () {
    Sanctum::actingAs(User::factory()->create());
    $quiz = quizFixture();
    Quiz::factory()->create();

    $response = $this->getJson('/api/v1/quizzes?per_page=1&page=1');

    $response->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('meta.total', 2)
        ->assertJsonStructure(['data' => [['id', 'title', 'questions_count']], 'links', 'meta']);
    assertNoAnswerKey($response->json());
});

test('rejects invalid quiz pagination', function (array $query) {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/v1/quizzes?'.http_build_query($query))->assertUnprocessable();
})->with([
    'zero page' => [['page' => 0]],
    'invalid page' => [['page' => 'text']],
    'zero size' => [['per_page' => 0]],
    'oversized page' => [['per_page' => 101]],
]);
