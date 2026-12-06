<?php

use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;

beforeEach(function () {
    RateLimiter::clear('login@example.com|127.0.0.1');
});

test('logs in a demo user and returns a usable bearer token', function () {
    $user = User::factory()->create(['email' => 'login@example.com', 'password' => 'password']);

    $response = $this->postJson('/api/v1/login', ['email' => $user->email, 'password' => 'password']);

    $response->assertOk()->assertJsonPath('data.user.id', $user->id)
        ->assertJsonPath('data.user.email', $user->email)
        ->assertJsonMissingPath('data.user.password');
    expect($response->json('data.token'))->toBeString()->not->toBeEmpty();
    $this->assertDatabaseCount('personal_access_tokens', 1);
    $this->withToken($response->json('data.token'))->getJson('/api/v1/quizzes')->assertOk();
});

test('returns 422 for invalid credentials without issuing a token', function () {
    User::factory()->create(['email' => 'login@example.com', 'password' => 'password']);

    $this->postJson('/api/v1/login', ['email' => 'login@example.com', 'password' => 'incorrect'])
        ->assertUnprocessable()->assertJsonValidationErrors('email');

    $this->assertDatabaseCount('personal_access_tokens', 0);
});

test('validates login credentials', function () {
    $this->postJson('/api/v1/login', [])->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
});

test('rate limits repeated login attempts', function () {
    $email = 'rate-limit@example.com';
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->postJson('/api/v1/login', ['email' => $email, 'password' => 'incorrect'])->assertUnprocessable();
    }

    $this->postJson('/api/v1/login', ['email' => $email, 'password' => 'incorrect'])->assertTooManyRequests();
});

test('returns 422 for malformed email values before login', function (mixed $email) {
    $this->postJson('/api/v1/login', ['email' => $email, 'password' => 'password'])->assertUnprocessable()->assertJsonValidationErrors('email');
    $this->assertDatabaseCount('personal_access_tokens', 0);
})->with([[['invalid']], [['address' => 'invalid']]]);
