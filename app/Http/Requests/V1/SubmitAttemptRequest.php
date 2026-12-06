<?php

declare(strict_types=1);

namespace App\Http\Requests\V1;

use App\Contracts\Repositories\V1\QuizRepositoryInterface;
use App\Models\Attempt;
use App\Rules\V1\CompleteQuizAnswers;
use Illuminate\Foundation\Http\FormRequest;

class SubmitAttemptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('submit', $this->route('attempt')) ?? false;
    }

    /** @return array<string,list<mixed>> */
    public function rules(QuizRepositoryInterface $quizzes): array
    {
        /** @var Attempt $attempt */
        $attempt = $this->route('attempt');

        return [
            'answers' => ['required', 'array', 'list', new CompleteQuizAnswers($attempt, $quizzes)],
            'answers.*' => ['required', 'array:question_id,option_id'],
            'answers.*.question_id' => ['required', 'integer', 'distinct'],
            'answers.*.option_id' => ['required', 'integer'],
        ];
    }
}
