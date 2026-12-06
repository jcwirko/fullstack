<?php

use App\Adapters\V1\MockEmailAdapter;
use App\Contracts\Repositories\V1\QuizResultNotificationRepositoryInterface;
use App\Jobs\V1\SendQuizResultsJob;
use App\Models\Attempt;
use App\Models\QuizResultNotification;

test('sends claimed results and marks the notification sent', function () {
    $attempt = Attempt::factory()->make(['id' => 12, 'user_id' => 1, 'quiz_id' => 2]);
    $notification = QuizResultNotification::factory()->make(['id' => 8, 'attempt_id' => 12]);
    $notification->setRelation('attempt', $attempt);
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $email = Mockery::mock(MockEmailAdapter::class);
    $notifications->shouldReceive('claim')->once()->with(8)->andReturn(true);
    $notifications->shouldReceive('find')->once()->with(8)->andReturn($notification);
    $email->shouldReceive('send')->once()->with($attempt);
    $notifications->shouldReceive('markSent')->once()->with(8);

    (new SendQuizResultsJob(8))->handle($notifications, $email);
});

test('does not resend a notification that cannot be claimed', function () {
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $email = Mockery::mock(MockEmailAdapter::class);
    $notifications->shouldReceive('claim')->once()->with(8)->andReturn(false);
    $notifications->shouldNotReceive('find');
    $notifications->shouldNotReceive('markSent');
    $email->shouldNotReceive('send');

    (new SendQuizResultsJob(8))->handle($notifications, $email);
});

test('records a retryable email failure and rethrows it for the worker', function () {
    $attempt = Attempt::factory()->make(['id' => 12, 'user_id' => 1, 'quiz_id' => 2]);
    $notification = QuizResultNotification::factory()->make(['id' => 8, 'attempt_id' => 12]);
    $notification->setRelation('attempt', $attempt);
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $email = Mockery::mock(MockEmailAdapter::class);
    $notifications->shouldReceive('claim')->once()->with(8)->andReturn(true);
    $notifications->shouldReceive('find')->once()->with(8)->andReturn($notification);
    $email->shouldReceive('send')->once()->with($attempt)->andThrow(new RuntimeException('mock email failure'));
    $notifications->shouldReceive('markRetryable')->once()->with(8, 'mock email failure');
    $notifications->shouldNotReceive('markSent');

    expect(fn () => (new SendQuizResultsJob(8))->handle($notifications, $email))->toThrow(RuntimeException::class, 'mock email failure');
});

test('marks an exhausted notification failed', function () {
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $notifications->shouldReceive('markFailed')->once()->with(8, 'all retries exhausted');
    $this->app->instance(QuizResultNotificationRepositoryInterface::class, $notifications);

    (new SendQuizResultsJob(8))->failed(new RuntimeException('all retries exhausted'));
});

test('records an unknown terminal failure without an exception', function () {
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $notifications->shouldReceive('markFailed')->once()->with(8, Mockery::type('string'));
    $this->app->instance(QuizResultNotificationRepositoryInterface::class, $notifications);

    (new SendQuizResultsJob(8))->failed(null);
});
