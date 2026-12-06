<?php

use App\Contracts\Repositories\V1\QuizResultNotificationRepositoryInterface;
use App\Jobs\V1\SendQuizResultsJob;
use App\Services\V1\ResultNotificationService;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Support\LazyCollection;
use Psr\Log\LoggerInterface;

test('dispatches an after commit results job', function () {
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $dispatcher = Mockery::mock(Dispatcher::class);
    $logger = Mockery::mock(LoggerInterface::class);
    $dispatcher->shouldReceive('dispatch')->once()->with(Mockery::on(fn (SendQuizResultsJob $job): bool => $job->notificationId === 8 && $job->afterCommit === true));
    $notifications->shouldNotReceive('recordDispatchFailure');
    $logger->shouldNotReceive('error');

    (new ResultNotificationService($notifications, $dispatcher, $logger))->dispatch(8);
});

test('records dispatch failures without failing the submission caller', function () {
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $dispatcher = Mockery::mock(Dispatcher::class);
    $logger = Mockery::mock(LoggerInterface::class);
    $dispatcher->shouldReceive('dispatch')->once()->andThrow(new RuntimeException('queue unavailable'));
    $notifications->shouldReceive('recordDispatchFailure')->once()->with(8, 'queue unavailable');
    $logger->shouldReceive('error')->once()->with(Mockery::type('string'), Mockery::type('array'));

    (new ResultNotificationService($notifications, $dispatcher, $logger))->dispatch(8);
});

test('redispatches recoverable notifications and reports their count', function () {
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $dispatcher = Mockery::mock(Dispatcher::class);
    $logger = Mockery::mock(LoggerInterface::class);
    $notifications->shouldReceive('recoverableIds')->once()->andReturn(new LazyCollection([8, 9]));
    $dispatcher->shouldReceive('dispatch')->once()->with(Mockery::on(fn (SendQuizResultsJob $job): bool => $job->notificationId === 8));
    $dispatcher->shouldReceive('dispatch')->once()->with(Mockery::on(fn (SendQuizResultsJob $job): bool => $job->notificationId === 9));

    expect((new ResultNotificationService($notifications, $dispatcher, $logger))->recover())->toBe(2);
});

test('returns zero when no notifications need recovery', function () {
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $dispatcher = Mockery::mock(Dispatcher::class);
    $logger = Mockery::mock(LoggerInterface::class);
    $notifications->shouldReceive('recoverableIds')->once()->andReturn(new LazyCollection);
    $dispatcher->shouldNotReceive('dispatch');

    expect((new ResultNotificationService($notifications, $dispatcher, $logger))->recover())->toBe(0);
});

test('preserves the caller result even when recording a dispatch error also fails', function () {
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $dispatcher = Mockery::mock(Dispatcher::class);
    $logger = Mockery::mock(LoggerInterface::class);
    $dispatcher->shouldReceive('dispatch')->once()->andThrow(new RuntimeException('queue offline'));
    $notifications->shouldReceive('recordDispatchFailure')->once()->with(8, 'queue offline')->andThrow(new RuntimeException('database offline'));
    $logger->shouldReceive('error')->twice();
    (new ResultNotificationService($notifications, $dispatcher, $logger))->dispatch(8);
});
