<?php

use App\Models\Option;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

require_once __DIR__.'/../Support.php';

test('returns 401 for quiz creation without authentication', function () {
    $this->postJson('/api/v1/quizzes', quizCreationPayload())->assertUnauthorized();
});

test('returns 403 when a regular user creates a quiz', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/v1/quizzes', quizCreationPayload())->assertForbidden();

    $this->assertDatabaseCount('quizzes', 0);
});

test('allows administrators to create an atomic quiz and returns safe data', function () {
    Sanctum::actingAs(User::factory()->state(['is_admin' => true])->create());

    $response = $this->postJson('/api/v1/quizzes', quizCreationPayload());

    $response->assertCreated()->assertJsonPath('data.title', 'AI fundamentals')->assertJsonCount(1, 'data.questions');
    assertNoAnswerKey($response->json());
    $this->assertDatabaseCount('quizzes', 1);
    $this->assertDatabaseCount('questions', 1);
    $this->assertDatabaseCount('options', 2);
    $this->assertDatabaseHas('options', ['text' => 'Regularization', 'is_correct' => true]);
});

test('returns 422 for invalid nested quiz data without partial persistence', function (string $field, mixed $value) {
    Sanctum::actingAs(User::factory()->state(['is_admin' => true])->create());
    $payload = quizCreationPayload();
    data_set($payload, $field, $value);

    $this->postJson('/api/v1/quizzes', $payload)->assertUnprocessable()->assertJsonValidationErrors($field);

    $this->assertDatabaseCount('quizzes', 0);
    $this->assertDatabaseCount('questions', 0);
    $this->assertDatabaseCount('options', 0);
})->with([
    'missing title' => ['title', null],
    'long title' => ['title', str_repeat('a', 256)],
    'empty questions' => ['questions', []],
    'missing question text' => ['questions.0.text', ''],
    'missing explanation' => ['questions.0.explanation', ''],
    'one option' => ['questions.0.options', [['text' => 'Only', 'is_correct' => true]]],
    'missing option text' => ['questions.0.options.0.text', ''],
    'invalid correctness flag' => ['questions.0.options.0.is_correct', 'yes'],
]);

test('rejects a question without exactly one correct option', function (bool $first, bool $second) {
    Sanctum::actingAs(User::factory()->state(['is_admin' => true])->create());
    $payload = quizCreationPayload();
    $payload['questions'][0]['options'][0]['is_correct'] = $first;
    $payload['questions'][0]['options'][1]['is_correct'] = $second;

    $this->postJson('/api/v1/quizzes', $payload)->assertUnprocessable()->assertJsonValidationErrors('questions.0.options');

    $this->assertDatabaseCount('quizzes', 0);
})->with(['no correct option' => [false, false], 'two correct options' => [true, true]]);

test('rolls back a quiz graph when saving an option fails', function () {
    Sanctum::actingAs(User::factory()->admin()->create());
    Option::creating(function (): void {
        throw new RuntimeException('Simulated database failure');
    });
    try {
        $this->postJson('/api/v1/quizzes', quizCreationPayload())->assertStatus(500);
        $this->assertDatabaseCount('quizzes', 0);
        $this->assertDatabaseCount('questions', 0);
        $this->assertDatabaseCount('options', 0);
    } finally {
        Option::flushEventListeners();
    }
});

test('supports content longer than the mysql text limit', function () {
    Sanctum::actingAs(User::factory()->admin()->create());
    $payload = quizCreationPayload();
    $long = str_repeat('a', 65536);
    $payload['questions'][0]['text'] = $long;
    $payload['questions'][0]['explanation'] = $long;
    $payload['questions'][0]['options'][0]['text'] = $long;
    $this->postJson('/api/v1/quizzes', $payload)->assertCreated()->assertJsonPath('data.questions.0.text', $long);
    $this->assertDatabaseHas('questions', ['text' => $long, 'explanation' => $long]);
    $this->assertDatabaseHas('options', ['text' => $long]);
});
