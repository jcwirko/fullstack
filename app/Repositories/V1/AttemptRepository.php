<?php

declare(strict_types=1);

namespace App\Repositories\V1;

use App\Contracts\Repositories\V1\AttemptRepositoryInterface;
use App\Enums\AttemptStatus;
use App\Models\Attempt;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AttemptRepository implements AttemptRepositoryInterface
{
    public function save(Attempt $model): Attempt
    {
        $model->save();

        return $model;
    }

    public function detail(Attempt $attempt): Attempt
    {
        return $attempt->load(['quiz.questions.options', 'answers.question.options', 'answers.option', 'notification']);
    }

    public function lockForSubmission(Attempt $attempt): Attempt
    {
        return Attempt::query()->with('quiz.questions.options')->lockForUpdate()->findOrFail($attempt->id);
    }

    public function claimCompletion(Attempt $attempt): bool
    {
        return Attempt::query()->whereKey($attempt->id)->where('status', AttemptStatus::InProgress)
            ->update(['status' => AttemptStatus::Completed]) === 1;
    }

    /** @return LengthAwarePaginator<int, Attempt> */
    public function history(User $user, int $perPage, int $page): LengthAwarePaginator
    {
        return Attempt::query()->whereBelongsTo($user)->with(['quiz', 'notification'])->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);
    }

    /** @return array{total_attempts:int,completed_attempts:int,average_percentage:float|null} */
    public function statistics(User $user): array
    {
        $stats = Attempt::query()->whereBelongsTo($user)->toBase()->selectRaw(
            'COUNT(*) AS total_attempts, COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END),0) AS completed_attempts, AVG(CASE WHEN status = ? THEN percentage ELSE NULL END) AS average_percentage',
            [AttemptStatus::Completed->value, AttemptStatus::Completed->value])->first();

        return ['total_attempts' => (int) $stats->total_attempts, 'completed_attempts' => (int) $stats->completed_attempts,
            'average_percentage' => $stats->average_percentage === null ? null : round((float) $stats->average_percentage, 2)];
    }
}
