<?php

use App\Models\AttemptAnswer;
use App\Repositories\V1\AttemptAnswerRepository;

test('persists the attemptanswer model and returns it', function () {
    $model = Mockery::mock(AttemptAnswer::class);
    $model->shouldReceive('save')->once()->andReturn(true);
    expect((new AttemptAnswerRepository)->save($model))->toBe($model);
});
