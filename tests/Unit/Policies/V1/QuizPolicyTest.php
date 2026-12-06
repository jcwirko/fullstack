<?php

use App\Models\User;
use App\Policies\V1\QuizPolicy;

test('allows only administrators to create quizzes', function (bool $admin) {
    $user = User::factory()->make();
    $user->is_admin = $admin;
    expect((new QuizPolicy)->create($user))->toBe($admin);
})->with([true, false]);
