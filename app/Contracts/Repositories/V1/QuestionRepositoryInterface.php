<?php

declare(strict_types=1);

namespace App\Contracts\Repositories\V1;

use App\Models\Question;

interface QuestionRepositoryInterface
{
    public function save(Question $model): Question;
}
