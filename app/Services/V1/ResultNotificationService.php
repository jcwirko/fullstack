<?php

declare(strict_types=1);

namespace App\Services\V1;

use App\Contracts\Repositories\V1\QuizResultNotificationRepositoryInterface;
use App\Jobs\V1\SendQuizResultsJob;
use Illuminate\Contracts\Bus\Dispatcher;
use Psr\Log\LoggerInterface;
use Throwable;

class ResultNotificationService
{
    public function __construct(private readonly QuizResultNotificationRepositoryInterface $notifications,
        private readonly Dispatcher $dispatcher, private readonly LoggerInterface $logger) {}

    public function dispatch(int $notificationId): void
    {
        try {
            $this->dispatcher->dispatch((new SendQuizResultsJob($notificationId))->afterCommit());
        } catch (Throwable $exception) {
            $this->logger->error('Quiz results dispatch failed.', ['notification_id' => $notificationId, 'exception' => $exception]);
            try {
                $this->notifications->recordDispatchFailure($notificationId, $exception->getMessage());
            } catch (Throwable $recordingFailure) {
                $this->logger->error('Could not record notification dispatch failure.', ['notification_id' => $notificationId, 'exception' => $recordingFailure]);
            }
        }
    }

    public function recover(): int
    {
        $count = 0;
        foreach ($this->notifications->recoverableIds() as $id) {
            $this->dispatch($id);
            $count++;
        }

        return $count;
    }
}
