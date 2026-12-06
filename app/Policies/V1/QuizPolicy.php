<?php

declare(strict_types=1);

namespace App\Policies\V1;

use App\Models\User;

class QuizPolicy
{
    public function create(User $user): bool
    {
        return $user->is_admin;
    }
}
