<?php

declare(strict_types=1);

namespace App\Factories\V1;

use App\Enums\AttemptStatus;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class AttemptFactory
{
    public function make(Quiz $quiz, User $user): Attempt
    {
        $attempt = new Attempt;
        $attempt->quiz_id = $quiz->id;
        $attempt->user_id = $user->id;
        $attempt->status = AttemptStatus::InProgress;

        return $attempt;
    }

    /**
     * @param  list<array{question_id:int,option_id:int}>  $input
     * @return Collection<int,AttemptAnswer>
     */
    public function answers(Attempt $attempt, array $input): Collection
    {
        $selected = collect($input)->keyBy('question_id');
        $answers = new Collection;
        foreach ($attempt->quiz->questions as $question) {
            $option = $question->options->firstWhere('id', $selected->get($question->id)['option_id']);
            if ($option === null) {
                throw new \LogicException('Validated option is missing.');
            }
            $answer = new AttemptAnswer;
            $answer->attempt_id = $attempt->id;
            $answer->question_id = $question->id;
            $answer->option_id = $option->id;
            $answer->is_correct = $option->is_correct;
            $answers->push($answer);
        }

        return $answers;
    }
}
