<?php

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;

function quizFixture(int $questionCount = 2): Quiz
{
    $quiz = Quiz::factory()->create();
    for ($index = 0; $index < $questionCount; $index++) {
        $question = Question::factory()->for($quiz)->create([
            'text' => "Question {$index}",
            'explanation' => "Explanation {$index}",
        ]);
        Option::factory()->for($question)->create(['text' => 'Correct answer', 'is_correct' => true]);
        Option::factory()->for($question)->create(['text' => 'Wrong answer', 'is_correct' => false]);
    }

    return $quiz->load('questions.options');
}

function quizAnswers(Quiz $quiz): array
{
    return $quiz->questions->map(fn (Question $question): array => [
        'question_id' => $question->id,
        'option_id' => $question->options->firstWhere('is_correct', true)->id,
    ])->all();
}

function quizCreationPayload(): array
{
    return [
        'title' => 'AI fundamentals',
        'questions' => [[
            'text' => 'What reduces overfitting?',
            'explanation' => 'Regularization limits model complexity.',
            'options' => [
                ['text' => 'Regularization', 'is_correct' => true],
                ['text' => 'Memorizing training data', 'is_correct' => false],
            ],
        ]],
    ];
}

function assertNoAnswerKey(array $data): void
{
    foreach ($data as $key => $value) {
        expect($key)->not->toBeIn(['is_correct', 'correct_option', 'correct_option_id', 'explanation']);
        if (is_array($value)) {
            assertNoAnswerKey($value);
        }
    }
}
