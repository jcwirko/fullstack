<?php

use App\Models\Question;
use App\Repositories\V1\QuestionRepository;

test('persists the question model and returns it', function () {
    $model = Mockery::mock(Question::class);
    $model->shouldReceive('save')->once()->andReturn(true);
    expect((new QuestionRepository)->save($model))->toBe($model);
});
