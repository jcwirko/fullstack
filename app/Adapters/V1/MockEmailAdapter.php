<?php

declare(strict_types=1);

namespace App\Adapters\V1;

use App\Models\Attempt;
use Psr\Log\LoggerInterface;

class MockEmailAdapter
{
    public function __construct(private readonly LoggerInterface $logger) {}

    public function send(Attempt $attempt): void
    {
        $this->logger->info('Mock quiz results email', [
            'name' => $attempt->user->name, 'email' => $attempt->user->email, 'quiz_title' => $attempt->quiz->title,
            'correct_count' => $attempt->correct_count, 'total' => $attempt->total, 'percentage' => $attempt->percentage,
            'performance_message' => $attempt->performance_message, 'completed_at' => $attempt->completed_at?->toISOString(),
        ]);
    }
}
