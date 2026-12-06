<?php

declare(strict_types=1);

namespace App\Contracts\Repositories\V1;

use App\Models\Quiz;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface QuizRepositoryInterface
{
    public function save(Quiz $model): Quiz;

    /** @return LengthAwarePaginator<int, Quiz> */
    public function paginate(int $perPage, int $page): LengthAwarePaginator;

    public function detail(Quiz $quiz): Quiz;
}
