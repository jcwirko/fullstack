<?php

use App\Adapters\V1\MockEmailAdapter;
use App\Enums\AttemptStatus;
use App\Models\Attempt;
use App\Models\Quiz;
use App\Models\User;
use Psr\Log\LoggerInterface;

test('logs a mocked results email containing the complete summary', function () {
    $user = User::factory()->make(['id' => 1, 'name' => 'Demo Learner', 'email' => 'learner@example.com']);
    $quiz = Quiz::factory()->make(['id' => 2, 'title' => 'AI fundamentals']);
    $attempt = Attempt::factory()->make([
        'user_id' => 1, 'quiz_id' => 2, 'status' => AttemptStatus::Completed,
        'correct_count' => 4, 'total' => 5, 'percentage' => 80.0, 'performance_message' => 'Excellent',
        'completed_at' => '2026-12-06 12:00:00',
    ]);
    $attempt->setRelation('user', $user)->setRelation('quiz', $quiz);
    $logger = Mockery::mock(LoggerInterface::class);
    $logger->shouldReceive('info')->once()->with('Mock quiz results email', Mockery::on(fn (array $context): bool => $context['name'] === 'Demo Learner' && $context['email'] === 'learner@example.com'
        && $context['quiz_title'] === 'AI fundamentals' && $context['correct_count'] === 4 && $context['total'] === 5
        && $context['percentage'] === 80.0 && $context['performance_message'] === 'Excellent'
        && str_starts_with($context['completed_at'], '2026-12-06T12:00:00')
    ));

    (new MockEmailAdapter($logger))->send($attempt);
});
