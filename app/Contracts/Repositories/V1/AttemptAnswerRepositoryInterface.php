<?php

declare(strict_types=1);

namespace App\Contracts\Repositories\V1;

use App\Models\AttemptAnswer;

interface AttemptAnswerRepositoryInterface
{
    public function save(AttemptAnswer $model): AttemptAnswer;
}
