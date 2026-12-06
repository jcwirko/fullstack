<?php

declare(strict_types=1);

namespace App\Repositories\V1;

use App\Contracts\Repositories\V1\QuizRepositoryInterface;
use App\Models\Quiz;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class QuizRepository implements QuizRepositoryInterface
{
    public function save(Quiz $model): Quiz
    {
        $model->save();

        return $model;
    }

    /** @return LengthAwarePaginator<int, Quiz> */
    public function paginate(int $perPage, int $page): LengthAwarePaginator
    {
        return Quiz::query()->withCount('questions')->orderBy('id')->paginate($perPage, ['*'], 'page', $page);
    }

    public function detail(Quiz $quiz): Quiz
    {
        return $quiz->load('questions.options')->loadCount('questions');
    }
}
