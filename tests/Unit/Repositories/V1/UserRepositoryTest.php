<?php

use App\Models\User;
use App\Repositories\V1\UserRepository;
use Laravel\Sanctum\NewAccessToken;
use Laravel\Sanctum\PersonalAccessToken;

test('returns the plain text token only when issuing it', function () {
    $user = Mockery::mock(User::class);
    $user->shouldReceive('createToken')->once()->with('quiz-api')->andReturn(new NewAccessToken(new PersonalAccessToken, 'secret-token'));
    expect((new UserRepository)->issue($user))->toBe('secret-token');
});
test('revokes the current access token', function () {
    $token = Mockery::mock(PersonalAccessToken::class);
    $token->shouldReceive('delete')->once()->andReturn(true);
    $user = Mockery::mock(User::class);
    $user->shouldReceive('currentAccessToken')->once()->andReturn($token);
    (new UserRepository)->revoke($user);
});
