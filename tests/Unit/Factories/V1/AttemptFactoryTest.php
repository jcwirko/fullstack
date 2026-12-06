<?php

use App\Enums\AttemptStatus;
use App\Factories\V1\AttemptFactory;
use App\Models\Attempt;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

test('builds a fresh attempt for the authenticated user', function () {
    $quiz = new Quiz;
    $quiz->id = 7;
    $user = new User;
    $user->id = 3;
    $attempt = (new AttemptFactory)->make($quiz, $user);
    expect($attempt->exists)->toBeFalse();
    expect($attempt->quiz_id)->toBe(7);
    expect($attempt->user_id)->toBe(3);
    expect($attempt->status)->toBe(AttemptStatus::InProgress);
    expect($attempt->completed_at)->toBeNull();
});

test('builds unsaved answer records with server calculated correctness', function () {
    $quiz = new Quiz;
    $question = new Question(['text' => 'Q', 'explanation' => 'E']);
    $question->id = 2;
    $correct = new Option(['text' => 'A', 'is_correct' => true]);
    $correct->id = 4;
    $wrong = new Option(['text' => 'B', 'is_correct' => false]);
    $wrong->id = 5;
    $question->setRelation('options', new Collection([$correct, $wrong]));
    $quiz->setRelation('questions', new Collection([$question]));
    $attempt = new Attempt;
    $attempt->id = 9;
    $attempt->setRelation('quiz', $quiz);
    $answers = (new AttemptFactory)->answers($attempt, [['question_id' => 2, 'option_id' => 5]]);
    expect($answers)->toHaveCount(1);
    expect($answers[0]->exists)->toBeFalse();
    expect($answers[0]->attempt_id)->toBe(9);
    expect($answers[0]->question_id)->toBe(2);
    expect($answers[0]->option_id)->toBe(5);
    expect($answers[0]->is_correct)->toBeFalse();
});
