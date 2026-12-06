<?php

use App\Adapters\V1\MockEmailAdapter;
use App\Contracts\Repositories\V1\QuizResultNotificationRepositoryInterface;
use App\Enums\NotificationStatus;
use App\Jobs\V1\SendQuizResultsJob;
use App\Models\Attempt;
use App\Models\QuizResultNotification;
use App\Models\User;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;

require_once __DIR__.'/../Support.php';

test('executes a result job and never resends a sent notification', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $attempt = Attempt::factory()->for($quiz)->for($user)->create();
    Queue::fake([SendQuizResultsJob::class]);
    $this->postJson("/api/v1/attempts/{$attempt->id}/submit", ['answers' => quizAnswers($quiz)])->assertOk();
    $notification = QuizResultNotification::where('attempt_id', $attempt->id)->firstOrFail();
    $email = $this->mock(MockEmailAdapter::class);
    $email->shouldReceive('send')->once()->with(Mockery::on(fn (Attempt $sent): bool => $sent->id === $attempt->id && $sent->user->email === $user->email && $sent->quiz->id === $quiz->id));
    $job = new SendQuizResultsJob($notification->id);
    $job->handle(app(QuizResultNotificationRepositoryInterface::class), $email);
    $job->handle(app(QuizResultNotificationRepositoryInterface::class), $email);
    $this->assertDatabaseHas('quiz_result_notifications', ['id' => $notification->id, 'status' => 'sent', 'last_error' => null]);
    expect($notification->fresh()->sent_at)->not->toBeNull();
});

test('keeps completion durable when the email fails and supports retry', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $attempt = Attempt::factory()->for($quiz)->for($user)->create();
    Queue::fake([SendQuizResultsJob::class]);
    $this->postJson("/api/v1/attempts/{$attempt->id}/submit", ['answers' => quizAnswers($quiz)])->assertOk();
    $notification = QuizResultNotification::where('attempt_id', $attempt->id)->firstOrFail();
    $email = $this->mock(MockEmailAdapter::class);
    $email->shouldReceive('send')->once()->andThrow(new RuntimeException('Simulated mail outage'));
    $job = new SendQuizResultsJob($notification->id);
    expect(fn () => $job->handle(app(QuizResultNotificationRepositoryInterface::class), $email))->toThrow(RuntimeException::class);
    $this->assertDatabaseHas('attempts', ['id' => $attempt->id, 'status' => 'completed', 'correct_count' => 2]);
    $this->assertDatabaseHas('quiz_result_notifications', ['id' => $notification->id, 'status' => 'pending', 'last_error' => 'Simulated mail outage']);
    $job->failed(new RuntimeException('Retries exhausted'));
    $this->assertDatabaseHas('quiz_result_notifications', ['id' => $notification->id, 'status' => 'failed']);
    $success = Mockery::mock(MockEmailAdapter::class);
    $success->shouldReceive('send')->once();
    $job->handle(app(QuizResultNotificationRepositoryInterface::class), $success);
    $this->assertDatabaseHas('quiz_result_notifications', ['id' => $notification->id, 'status' => 'sent']);
});

test('returns completed results when queue dispatch fails and retains a recoverable notification', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    $quiz = quizFixture();
    $attempt = Attempt::factory()->for($user)->for($quiz)->create();
    $dispatcher = Mockery::mock(Dispatcher::class);
    $dispatcher->shouldReceive('dispatch')->once()->andThrow(new RuntimeException('Queue offline'));
    $this->app->instance(Dispatcher::class, $dispatcher);
    $this->postJson("/api/v1/attempts/{$attempt->id}/submit", ['answers' => quizAnswers($quiz)])
        ->assertOk()->assertJsonPath('data.status', 'completed')->assertJsonPath('data.percentage', 100);
    $this->assertDatabaseHas('quiz_result_notifications', ['attempt_id' => $attempt->id, 'status' => 'pending', 'last_error' => 'Queue offline']);
    $this->assertDatabaseCount('attempt_answers', 2);
});

test('recovers pending failed and abandoned processing notifications but excludes sent or active jobs', function () {
    $this->travelTo(now()->startOfSecond());
    $pending = QuizResultNotification::factory()->create();
    $failed = QuizResultNotification::factory()->create(['status' => NotificationStatus::Failed]);
    $stale = QuizResultNotification::factory()->create(['status' => NotificationStatus::Processing, 'processing_at' => now()->subMinutes(6)]);
    QuizResultNotification::factory()->create(['status' => NotificationStatus::Processing, 'processing_at' => now()]);
    QuizResultNotification::factory()->create(['status' => NotificationStatus::Sent, 'sent_at' => now()]);
    Queue::fake([SendQuizResultsJob::class]);
    $this->artisan('quiz:redispatch-results')->expectsOutput('Dispatched 3 result notifications.')->assertSuccessful();
    Queue::assertPushed(SendQuizResultsJob::class, 3);
    foreach ([$pending, $failed, $stale] as $notification) {
        Queue::assertPushed(SendQuizResultsJob::class, fn (SendQuizResultsJob $job): bool => $job->notificationId === $notification->id);
    }
    $this->assertDatabaseHas('quiz_result_notifications', ['id' => $stale->id, 'status' => 'pending']);
});

test('allows only one worker to claim a notification and preserves a sent status after terminal failure', function () {
    $notification = QuizResultNotification::factory()->create();
    $repository = app(QuizResultNotificationRepositoryInterface::class);
    expect($repository->claim($notification->id))->toBeTrue();
    expect($repository->claim($notification->id))->toBeFalse();
    $repository->markSent($notification->id);
    $repository->markFailed($notification->id, 'late failure');
    $repository->markRetryable($notification->id, 'late retry');
    $repository->recordDispatchFailure($notification->id, 'late dispatch');
    $this->assertDatabaseHas('quiz_result_notifications', ['id' => $notification->id, 'status' => 'sent', 'last_error' => null]);
});
