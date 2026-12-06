<?php

declare(strict_types=1);

namespace App\Repositories\V1;

use App\Contracts\Repositories\V1\QuestionRepositoryInterface;
use App\Models\Question;

class QuestionRepository implements QuestionRepositoryInterface
{
    public function save(Question $model): Question
    {
        $model->save();

        return $model;
    }
}
