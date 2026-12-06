<?php

use App\Contracts\Repositories\V1\AttemptAnswerRepositoryInterface;
use App\Contracts\Repositories\V1\AttemptRepositoryInterface;
use App\Contracts\Repositories\V1\QuizResultNotificationRepositoryInterface;
use App\Enums\AttemptStatus;
use App\Enums\NotificationStatus;
use App\Factories\V1\AttemptFactory;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\QuizResultNotification;
use App\Services\V1\AttemptService;
use App\Services\V1\ScoringService;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpKernel\Exception\HttpException;

function attemptServiceDependencies(): array
{
    $attempts = Mockery::mock(AttemptRepositoryInterface::class);
    $answers = Mockery::mock(AttemptAnswerRepositoryInterface::class);
    $notifications = Mockery::mock(QuizResultNotificationRepositoryInterface::class);
    $factory = Mockery::mock(AttemptFactory::class);
    $scoring = Mockery::mock(ScoringService::class);
    $connection = Mockery::mock(ConnectionInterface::class);
    $connection->shouldReceive('transaction')->once()->andReturnUsing(fn (Closure $callback) => $callback());

    return [$attempts, $answers, $notifications, $factory, $scoring, $connection];
}

test('completes an attempt with score answers and a pending notification in one transaction', function () {
    $this->travelTo(now()->startOfSecond());
    $attempt = Attempt::factory()->make(['id' => 7, 'user_id' => 1, 'quiz_id' => 2]);
    $correct = AttemptAnswer::factory()->make(['attempt_id' => 7, 'question_id' => 10, 'option_id' => 30, 'is_correct' => true]);
    $wrong = AttemptAnswer::factory()->make(['attempt_id' => 7, 'question_id' => 11, 'option_id' => 31, 'is_correct' => false]);
    [$attempts, $answers, $notifications, $factory, $scoring, $connection] = attemptServiceDependencies();
    $input = [['question_id' => 10, 'option_id' => 30], ['question_id' => 11, 'option_id' => 31]];
    $attempts->shouldReceive('lockForSubmission')->once()->with($attempt)->andReturn($attempt);
    $attempts->shouldReceive('claimCompletion')->once()->with($attempt)->andReturn(true);
    $factory->shouldReceive('answers')->once()->with($attempt, $input)->andReturn(new Collection([$correct, $wrong]));
    $scoring->shouldReceive('calculate')->once()->with(1, 2)->andReturn(['correct_count' => 1, 'total' => 2, 'percentage' => 50.0, 'performance_message' => 'Good effort']);
    $answers->shouldReceive('save')->once()->with($correct)->andReturn($correct);
    $answers->shouldReceive('save')->once()->with($wrong)->andReturn($wrong);
    $attempts->shouldReceive('save')->once()->with(Mockery::on(fn (Attempt $model): bool => $model === $attempt && $model->status === AttemptStatus::Completed && $model->correct_count === 1 && $model->total === 2
        && $model->percentage === 50.0 && $model->performance_message === 'Good effort' && $model->completed_at->equalTo(now())
    ))->andReturn($attempt);
    $notifications->shouldReceive('save')->once()->with(Mockery::on(fn (QuizResultNotification $notification): bool => ! $notification->exists && $notification->attempt_id === 7 && $notification->status === NotificationStatus::Pending
    ))->andReturn(new QuizResultNotification);
    $attempts->shouldReceive('detail')->once()->with($attempt)->andReturn($attempt);

    $result = (new AttemptService($attempts, $answers, $notifications, $factory, $scoring, $connection))->submit($attempt, $input);

    expect($result)->toBe($attempt);
});

test('rejects an already completed attempt before claiming or writing', function () {
    $attempt = Attempt::factory()->make(['id' => 7, 'user_id' => 1, 'quiz_id' => 2, 'status' => AttemptStatus::Completed]);
    [$attempts, $answers, $notifications, $factory, $scoring, $connection] = attemptServiceDependencies();
    $attempts->shouldReceive('lockForSubmission')->once()->with($attempt)->andReturn($attempt);
    $attempts->shouldNotReceive('claimCompletion');
    $attempts->shouldNotReceive('save');
    $answers->shouldNotReceive('save');
    $notifications->shouldNotReceive('save');

    try {
        (new AttemptService($attempts, $answers, $notifications, $factory, $scoring, $connection))->submit($attempt, []);
        $this->fail('Expected a completion conflict.');
    } catch (HttpException $exception) {
        expect($exception->getStatusCode())->toBe(409);
    }
});

test('rejects an attempt claimed concurrently without saving answers', function () {
    $attempt = Attempt::factory()->make(['id' => 7, 'user_id' => 1, 'quiz_id' => 2]);
    [$attempts, $answers, $notifications, $factory, $scoring, $connection] = attemptServiceDependencies();
    $attempts->shouldReceive('lockForSubmission')->once()->with($attempt)->andReturn($attempt);
    $attempts->shouldReceive('claimCompletion')->once()->with($attempt)->andReturn(false);
    $answers->shouldNotReceive('save');
    $notifications->shouldNotReceive('save');

    try {
        (new AttemptService($attempts, $answers, $notifications, $factory, $scoring, $connection))->submit($attempt, []);
        $this->fail('Expected a concurrent completion conflict.');
    } catch (HttpException $exception) {
        expect($exception->getStatusCode())->toBe(409);
    }
});

test('propagates answer persistence errors and never creates a notification', function () {
    $attempt = Attempt::factory()->make(['id' => 7, 'user_id' => 1, 'quiz_id' => 2]);
    $answer = AttemptAnswer::factory()->make(['attempt_id' => 7, 'question_id' => 10, 'option_id' => 30, 'is_correct' => true]);
    [$attempts, $answers, $notifications, $factory, $scoring, $connection] = attemptServiceDependencies();
    $attempts->shouldReceive('lockForSubmission')->once()->with($attempt)->andReturn($attempt);
    $attempts->shouldReceive('claimCompletion')->once()->with($attempt)->andReturn(true);
    $factory->shouldReceive('answers')->once()->with($attempt, [])->andReturn(new Collection([$answer]));
    $scoring->shouldReceive('calculate')->with(1, 1)->andReturn(['correct_count' => 1, 'total' => 1, 'percentage' => 100.0, 'performance_message' => 'Excellent']);
    $answers->shouldReceive('save')->once()->with($answer)->andThrow(new RuntimeException('answer write failed'));
    $notifications->shouldNotReceive('save');

    expect(fn () => (new AttemptService($attempts, $answers, $notifications, $factory, $scoring, $connection))->submit($attempt, []))->toThrow(RuntimeException::class, 'answer write failed');
});
