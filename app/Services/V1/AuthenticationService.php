<?php

declare(strict_types=1);

namespace App\Services\V1;

use App\Contracts\Repositories\V1\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Validation\ValidationException;

class AuthenticationService
{
    public function __construct(private readonly UserRepositoryInterface $users, private readonly Hasher $hasher) {}

    /** @return array{token:string,user:User} */
    public function login(string $email, string $password): array
    {
        $user = $this->users->findByEmail($email);
        if ($user === null || ! $this->hasher->check($password, $user->password)) {
            throw ValidationException::withMessages(['email' => ['The provided credentials are incorrect.']]);
        }

        return ['token' => $this->users->issue($user), 'user' => $user];
    }

    public function logout(User $user): void
    {
        $this->users->revoke($user);
    }
}
