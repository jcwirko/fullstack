<?php

declare(strict_types=1);

namespace App\Services\V1;

use App\Contracts\Repositories\V1\AttemptAnswerRepositoryInterface;
use App\Contracts\Repositories\V1\AttemptRepositoryInterface;
use App\Contracts\Repositories\V1\QuizResultNotificationRepositoryInterface;
use App\Enums\AttemptStatus;
use App\Enums\NotificationStatus;
use App\Factories\V1\AttemptFactory;
use App\Models\Attempt;
use App\Models\QuizResultNotification;
use Illuminate\Database\ConnectionInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class AttemptService
{
    public function __construct(private readonly AttemptRepositoryInterface $attempts, private readonly AttemptAnswerRepositoryInterface $answers,
        private readonly QuizResultNotificationRepositoryInterface $notifications, private readonly AttemptFactory $factory,
        private readonly ScoringService $scoring, private readonly ConnectionInterface $connection) {}

    /** @param list<array{question_id:int,option_id:int}> $input */
    public function submit(Attempt $attempt, array $input): Attempt
    {
        return $this->connection->transaction(function () use ($attempt, $input): Attempt {
            $attempt = $this->attempts->lockForSubmission($attempt);
            if ($attempt->status === AttemptStatus::Completed) {
                throw new ConflictHttpException('This attempt has already been submitted.');
            }
            if (! $this->attempts->claimCompletion($attempt)) {
                throw new ConflictHttpException('This attempt has already been submitted.');
            }
            $answers = $this->factory->answers($attempt, $input);
            $score = $this->scoring->calculate($answers->where('is_correct', true)->count(), $answers->count());
            foreach ($answers as $answer) {
                $this->answers->save($answer);
            }
            $attempt->status = AttemptStatus::Completed;
            $attempt->correct_count = $score['correct_count'];
            $attempt->total = $score['total'];
            $attempt->percentage = $score['percentage'];
            $attempt->performance_message = $score['performance_message'];
            $attempt->completed_at = now();
            $this->attempts->save($attempt);
            $notification = new QuizResultNotification;
            $notification->attempt_id = $attempt->id;
            $notification->status = NotificationStatus::Pending;
            $this->notifications->save($notification);

            return $this->attempts->detail($attempt);
        });
    }
}
