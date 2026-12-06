<?php

use App\Models\Quiz;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('seeds exactly two demo accounts and at least two complete quizzes idempotently', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);
    expect(User::count())->toBe(2);
    expect(User::where('is_admin', true)->count())->toBe(1);
    $quizzes = Quiz::with('questions.options')->get();
    expect($quizzes)->toHaveCount(2);
    foreach ($quizzes as $quiz) {
        expect($quiz->questions->count())->toBeGreaterThanOrEqual(5);
        foreach ($quiz->questions as $question) {
            expect($question->options->where('is_correct', true))->toHaveCount(1);
            expect($question->explanation)->not->toBeEmpty();
        }
    }
});
