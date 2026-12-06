<?php

declare(strict_types=1);

namespace App\Repositories\V1;

use App\Contracts\Repositories\V1\AttemptAnswerRepositoryInterface;
use App\Models\AttemptAnswer;

class AttemptAnswerRepository implements AttemptAnswerRepositoryInterface
{
    public function save(AttemptAnswer $model): AttemptAnswer
    {
        $model->save();

        return $model;
    }
}
