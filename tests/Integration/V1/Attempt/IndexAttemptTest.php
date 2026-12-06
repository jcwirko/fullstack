<?php

use App\Models\Attempt;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

require_once __DIR__.'/../Support.php';

test('returns 401 for attempt history without authentication', function () {
    $this->getJson('/api/v1/users/me/attempts')->assertUnauthorized();
});

test('lists only the authenticated users attempts and preserves retakes', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $first = Attempt::factory()->for($user)->for($quiz)->create();
    $second = Attempt::factory()->for($user)->for($quiz)->create();
    Attempt::factory()->for($quiz)->create();

    $response = $this->getJson('/api/v1/users/me/attempts?per_page=1');

    $response->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('meta.total', 2)->assertJsonPath('data.0.id', $second->id);
    assertNoAnswerKey($response->json());
    $this->getJson('/api/v1/users/me/attempts?per_page=1&page=2')->assertOk()->assertJsonPath('data.0.id', $first->id);
});

test('returns an empty history for a user with no attempts', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/v1/users/me/attempts')->assertOk()->assertJsonCount(0, 'data')->assertJsonPath('meta.total', 0);
});

test('validates history pagination', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/v1/users/me/attempts?per_page=101')->assertUnprocessable()->assertJsonValidationErrors('per_page');
});
