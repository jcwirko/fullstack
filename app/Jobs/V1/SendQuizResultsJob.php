<?php

declare(strict_types=1);

namespace App\Jobs\V1;

use App\Adapters\V1\MockEmailAdapter;
use App\Contracts\Repositories\V1\QuizResultNotificationRepositoryInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class SendQuizResultsJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    /** @var list<int> */
    public array $backoff = [10, 60, 120];

    public function __construct(public int $notificationId) {}

    public function handle(QuizResultNotificationRepositoryInterface $notifications, MockEmailAdapter $email): void
    {
        if (! $notifications->claim($this->notificationId)) {
            return;
        }
        try {
            $notification = $notifications->find($this->notificationId);
            $email->send($notification->attempt);
            $notifications->markSent($this->notificationId);
        } catch (Throwable $exception) {
            $notifications->markRetryable($this->notificationId, $exception->getMessage());
            throw $exception;
        }
    }

    public function failed(?Throwable $exception): void
    {
        app(QuizResultNotificationRepositoryInterface::class)->markFailed($this->notificationId, $exception?->getMessage() ?? 'Unknown notification failure.');
    }
}
