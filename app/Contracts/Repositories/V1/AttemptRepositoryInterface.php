<?php

declare(strict_types=1);

namespace App\Contracts\Repositories\V1;

use App\Models\Attempt;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface AttemptRepositoryInterface
{
    public function save(Attempt $model): Attempt;

    public function detail(Attempt $attempt): Attempt;

    public function lockForSubmission(Attempt $attempt): Attempt;

    public function claimCompletion(Attempt $attempt): bool;

    /** @return LengthAwarePaginator<int, Attempt> */
    public function history(User $user, int $perPage, int $page): LengthAwarePaginator;

    /** @return array{total_attempts:int,completed_attempts:int,average_percentage:float|null} */
    public function statistics(User $user): array;
}
