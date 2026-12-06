<?php

declare(strict_types=1);

namespace App\Contracts\Repositories\V1;

use App\Models\QuizResultNotification;
use Illuminate\Support\LazyCollection;

interface QuizResultNotificationRepositoryInterface
{
    public function save(QuizResultNotification $model): QuizResultNotification;

    public function find(int $id): QuizResultNotification;

    public function claim(int $id): bool;

    public function markSent(int $id): void;

    public function markRetryable(int $id, string $error): void;

    public function markFailed(int $id, string $error): void;

    public function recordDispatchFailure(int $id, string $error): void;

    /** @return LazyCollection<int,int> */
    public function recoverableIds(): LazyCollection;
}
