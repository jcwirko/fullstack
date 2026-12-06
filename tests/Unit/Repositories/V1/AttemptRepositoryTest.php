<?php

use App\Models\Attempt;
use App\Repositories\V1\AttemptRepository;

test('persists the attempt model and returns it', function () {
    $model = Mockery::mock(Attempt::class);
    $model->shouldReceive('save')->once()->andReturn(true);
    $repository = new AttemptRepository;
    expect($repository->save($model))->toBe($model);
});
