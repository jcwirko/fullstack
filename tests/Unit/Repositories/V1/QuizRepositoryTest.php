<?php

use App\Models\Quiz;
use App\Repositories\V1\QuizRepository;

test('persists the quiz model and returns it', function () {
    $model = Mockery::mock(Quiz::class);
    $model->shouldReceive('save')->once()->andReturn(true);
    $repository = new QuizRepository;
    expect($repository->save($model))->toBe($model);
});
