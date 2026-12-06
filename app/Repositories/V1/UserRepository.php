<?php

declare(strict_types=1);

namespace App\Repositories\V1;

use App\Contracts\Repositories\V1\UserRepositoryInterface;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    public function issue(User $user): string
    {
        return $user->createToken('quiz-api')->plainTextToken;
    }

    public function revoke(User $user): void
    {
        $token = $user->currentAccessToken();
        $token->delete();
    }
}
