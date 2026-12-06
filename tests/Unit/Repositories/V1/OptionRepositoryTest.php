<?php

use App\Models\Option;
use App\Repositories\V1\OptionRepository;

test('persists the option model and returns it', function () {
    $model = Mockery::mock(Option::class);
    $model->shouldReceive('save')->once()->andReturn(true);
    expect((new OptionRepository)->save($model))->toBe($model);
});
