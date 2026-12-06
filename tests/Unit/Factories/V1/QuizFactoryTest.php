<?php

use App\Factories\V1\QuizFactory;

test('builds an unsaved quiz graph from validated data', function () {
    $quiz = (new QuizFactory)->make(['title' => 'AI', 'questions' => [['text' => 'Question', 'explanation' => 'Reason', 'options' => [['text' => 'Yes', 'is_correct' => true], ['text' => 'No', 'is_correct' => false]]]]]);
    expect($quiz->exists)->toBeFalse();
    expect($quiz->title)->toBe('AI');
    expect($quiz->questions)->toHaveCount(1);
    expect($quiz->questions[0]->options)->toHaveCount(2);
    expect($quiz->questions[0]->options[0]->is_correct)->toBeTrue();
    expect($quiz->questions[0]->exists)->toBeFalse();
});
