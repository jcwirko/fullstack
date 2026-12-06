<?php

use App\Models\User;

test('returns 401 for logout without authentication', function () {
    $this->postJson('/api/v1/logout')->assertUnauthorized();
});

test('revokes only the current token on logout', function () {
    $user = User::factory()->create();
    $token = $user->createToken('current');
    $other = $user->createToken('other');

    $this->withToken($token->plainTextToken)->postJson('/api/v1/logout')->assertOk()->assertJsonStructure(['data' => ['message']]);

    $this->assertDatabaseMissing('personal_access_tokens', ['id' => $token->accessToken->id]);
    $this->assertDatabaseHas('personal_access_tokens', ['id' => $other->accessToken->id]);
    $this->app['auth']->forgetGuards();
    $this->withToken($token->plainTextToken)->getJson('/api/v1/quizzes')->assertUnauthorized();
});
