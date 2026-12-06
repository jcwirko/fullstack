<?php

use App\Contracts\Repositories\V1\OptionRepositoryInterface;
use App\Contracts\Repositories\V1\QuestionRepositoryInterface;
use App\Contracts\Repositories\V1\QuizRepositoryInterface;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Services\V1\QuizService;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Eloquent\Collection;

test('persists a quiz graph atomically with generated parent ids', function () {
    $quiz = Quiz::factory()->make();
    $question = Question::factory()->make(['quiz_id' => 0]);
    $option = Option::factory()->make(['question_id' => 0]);
    $question->setRelation('options', new Collection([$option]));
    $quiz->setRelation('questions', new Collection([$question]));
    $quizzes = Mockery::mock(QuizRepositoryInterface::class);
    $questions = Mockery::mock(QuestionRepositoryInterface::class);
    $options = Mockery::mock(OptionRepositoryInterface::class);
    $connection = Mockery::mock(ConnectionInterface::class);
    $connection->shouldReceive('transaction')->once()->andReturnUsing(fn (Closure $callback) => $callback());
    $quizzes->shouldReceive('save')->once()->with($quiz)->andReturnUsing(function (Quiz $model): Quiz {
        $model->id = 10;

        return $model;
    });
    $questions->shouldReceive('save')->once()->with(Mockery::on(fn (Question $model): bool => $model === $question && $model->quiz_id === 10))
        ->andReturnUsing(function (Question $model): Question {
            $model->id = 20;

            return $model;
        });
    $options->shouldReceive('save')->once()->with(Mockery::on(fn (Option $model): bool => $model === $option && $model->question_id === 20))->andReturn($option);

    $result = (new QuizService($quizzes, $questions, $options, $connection))->create($quiz);

    expect($result)->toBe($quiz);
});

test('propagates quiz persistence failure and stops saving descendants', function () {
    $quiz = Quiz::factory()->make();
    $quizzes = Mockery::mock(QuizRepositoryInterface::class);
    $questions = Mockery::mock(QuestionRepositoryInterface::class);
    $options = Mockery::mock(OptionRepositoryInterface::class);
    $connection = Mockery::mock(ConnectionInterface::class);
    $connection->shouldReceive('transaction')->once()->andReturnUsing(fn (Closure $callback) => $callback());
    $quizzes->shouldReceive('save')->once()->with($quiz)->andThrow(new RuntimeException('write failed'));
    $questions->shouldNotReceive('save');
    $options->shouldNotReceive('save');

    expect(fn () => (new QuizService($quizzes, $questions, $options, $connection))->create($quiz))->toThrow(RuntimeException::class, 'write failed');
});
