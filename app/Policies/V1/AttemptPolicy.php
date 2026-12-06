<?php

declare(strict_types=1);

namespace App\Policies\V1;

use App\Models\Attempt;
use App\Models\User;

class AttemptPolicy
{
    public function view(User $user, Attempt $attempt): bool
    {
        return $user->id === $attempt->user_id;
    }

    public function submit(User $user, Attempt $attempt): bool
    {
        return $user->id === $attempt->user_id;
    }
}
