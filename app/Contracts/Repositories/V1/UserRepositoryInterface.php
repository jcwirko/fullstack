<?php

declare(strict_types=1);

namespace App\Contracts\Repositories\V1;

use App\Models\User;

interface UserRepositoryInterface
{
    public function findByEmail(string $email): ?User;

    public function issue(User $user): string;

    public function revoke(User $user): void;
}
