<?php

use App\Models\Attempt;
use App\Models\User;
use App\Policies\V1\AttemptPolicy;

test('only permits the owner to view and submit an attempt', function (int $userId, bool $allowed) {
    $user = User::factory()->make();
    $user->id = $userId;
    $attempt = Attempt::factory()->make(['user_id' => 1, 'quiz_id' => 1]);
    expect((new AttemptPolicy)->view($user, $attempt))->toBe($allowed);
    expect((new AttemptPolicy)->submit($user, $attempt))->toBe($allowed);
})->with([[1, true], [2, false]]);
