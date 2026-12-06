<?php

use App\Contracts\Repositories\V1\UserRepositoryInterface;
use App\Models\User;
use App\Services\V1\AuthenticationService;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Validation\ValidationException;

test('issues a token for valid credentials', function () {
    $user = User::factory()->make(['id' => 12, 'email' => 'user@example.com']);
    $users = Mockery::mock(UserRepositoryInterface::class);
    $hasher = Mockery::mock(Hasher::class);
    $users->shouldReceive('findByEmail')->once()->with('user@example.com')->andReturn($user);
    $hasher->shouldReceive('check')->once()->with('secret', $user->password)->andReturn(true);
    $users->shouldReceive('issue')->once()->with($user)->andReturn('plain-token');

    $result = (new AuthenticationService($users, $hasher))->login('user@example.com', 'secret');

    expect($result)->toBe(['token' => 'plain-token', 'user' => $user]);
});

test('rejects a missing account without issuing a token', function () {
    $users = Mockery::mock(UserRepositoryInterface::class);
    $hasher = Mockery::mock(Hasher::class);
    $users->shouldReceive('findByEmail')->once()->with('missing@example.com')->andReturnNull();
    $users->shouldNotReceive('issue');
    $hasher->shouldNotReceive('check');

    expect(fn () => (new AuthenticationService($users, $hasher))->login('missing@example.com', 'secret'))->toThrow(ValidationException::class);
});

test('rejects an incorrect password without issuing a token', function () {
    $user = User::factory()->make();
    $users = Mockery::mock(UserRepositoryInterface::class);
    $hasher = Mockery::mock(Hasher::class);
    $users->shouldReceive('findByEmail')->once()->with($user->email)->andReturn($user);
    $hasher->shouldReceive('check')->once()->with('incorrect', $user->password)->andReturn(false);
    $users->shouldNotReceive('issue');

    expect(fn () => (new AuthenticationService($users, $hasher))->login($user->email, 'incorrect'))->toThrow(ValidationException::class);
});

test('revokes the current user token on logout', function () {
    $user = User::factory()->make();
    $users = Mockery::mock(UserRepositoryInterface::class);
    $hasher = Mockery::mock(Hasher::class);
    $users->shouldReceive('revoke')->once()->with($user);

    (new AuthenticationService($users, $hasher))->logout($user);
});
