<?php

declare(strict_types=1);

namespace App\Repositories\V1;

use App\Contracts\Repositories\V1\QuizResultNotificationRepositoryInterface;
use App\Enums\NotificationStatus;
use App\Models\QuizResultNotification;
use Illuminate\Support\LazyCollection;

class QuizResultNotificationRepository implements QuizResultNotificationRepositoryInterface
{
    public function save(QuizResultNotification $model): QuizResultNotification
    {
        $model->save();

        return $model;
    }

    public function find(int $id): QuizResultNotification
    {
        return QuizResultNotification::query()->with(['attempt.user', 'attempt.quiz'])->findOrFail($id);
    }

    public function claim(int $id): bool
    {
        return QuizResultNotification::query()->whereKey($id)->whereIn('status', [NotificationStatus::Pending, NotificationStatus::Failed])
            ->update(['status' => NotificationStatus::Processing, 'processing_at' => now(), 'last_error' => null]) === 1;
    }

    public function markSent(int $id): void
    {
        QuizResultNotification::query()->whereKey($id)->where('status', NotificationStatus::Processing)
            ->update(['status' => NotificationStatus::Sent, 'sent_at' => now(), 'processing_at' => null, 'last_error' => null]);
    }

    public function markRetryable(int $id, string $error): void
    {
        QuizResultNotification::query()->whereKey($id)->where('status', NotificationStatus::Processing)
            ->update(['status' => NotificationStatus::Pending, 'processing_at' => null, 'last_error' => $error]);
    }

    public function markFailed(int $id, string $error): void
    {
        QuizResultNotification::query()->whereKey($id)->where('status', '!=', NotificationStatus::Sent)
            ->update(['status' => NotificationStatus::Failed, 'processing_at' => null, 'last_error' => $error]);
    }

    public function recordDispatchFailure(int $id, string $error): void
    {
        QuizResultNotification::query()->whereKey($id)->where('status', NotificationStatus::Pending)->update(['last_error' => $error]);
    }

    /** @return LazyCollection<int,int> */
    public function recoverableIds(): LazyCollection
    {
        QuizResultNotification::query()->where('status', NotificationStatus::Processing)->where('processing_at', '<', now()->subMinutes(5))
            ->update(['status' => NotificationStatus::Pending, 'processing_at' => null, 'last_error' => 'Processing lease expired.']);

        return QuizResultNotification::query()->whereIn('status', [NotificationStatus::Pending, NotificationStatus::Failed])
            ->lazyById(100)->map(fn (QuizResultNotification $notification): int => $notification->id);
    }
}
