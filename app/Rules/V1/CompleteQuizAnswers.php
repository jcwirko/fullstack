<?php

declare(strict_types=1);

namespace App\Rules\V1;

use App\Contracts\Repositories\V1\QuizRepositoryInterface;
use App\Models\Attempt;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CompleteQuizAnswers implements ValidationRule
{
    public function __construct(private readonly Attempt $attempt, private readonly QuizRepositoryInterface $quizzes) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_array($value)) {
            $fail('Answers must be an array.');

            return;
        }
        $questions = $this->quizzes->detail($this->attempt->quiz)->questions->keyBy('id');
        if (count($value) !== $questions->count()) {
            $fail('Answer every question exactly once.');

            return;
        }
        $seen = [];
        foreach ($value as $answer) {
            if (! is_array($answer) || ! isset($answer['question_id'],$answer['option_id']) || ! is_numeric($answer['question_id']) || ! is_numeric($answer['option_id'])) {
                $fail('Every answer requires a question and an option.');

                return;
            }
            $questionId = (int) $answer['question_id'];
            $optionId = (int) $answer['option_id'];
            $question = $questions->get($questionId);
            if (isset($seen[$questionId]) || $question === null || ! $question->options->contains('id', $optionId)) {
                $fail('Each question must belong to this quiz and each option to its question, without duplicates.');

                return;
            }
            $seen[$questionId] = true;
        }
    }
}
