<?php

declare(strict_types=1);

namespace App\Services\V1;

use App\Contracts\Repositories\V1\OptionRepositoryInterface;
use App\Contracts\Repositories\V1\QuestionRepositoryInterface;
use App\Contracts\Repositories\V1\QuizRepositoryInterface;
use App\Models\Quiz;
use Illuminate\Database\ConnectionInterface;

class QuizService
{
    public function __construct(private readonly QuizRepositoryInterface $quizzes, private readonly QuestionRepositoryInterface $questions,
        private readonly OptionRepositoryInterface $options, private readonly ConnectionInterface $connection) {}

    public function create(Quiz $quiz): Quiz
    {
        return $this->connection->transaction(function () use ($quiz): Quiz {
            $this->quizzes->save($quiz);
            foreach ($quiz->questions as $question) {
                $question->quiz_id = $quiz->id;
                $this->questions->save($question);
                foreach ($question->options as $option) {
                    $option->question_id = $question->id;
                    $this->options->save($option);
                }
            }

            return $quiz;
        });
    }
}
