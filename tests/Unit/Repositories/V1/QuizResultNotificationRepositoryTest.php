<?php

use App\Models\QuizResultNotification;
use App\Repositories\V1\QuizResultNotificationRepository;

test('persists the quizresultnotification model and returns it', function () {
    $model = Mockery::mock(QuizResultNotification::class);
    $model->shouldReceive('save')->once()->andReturn(true);
    $repository = new QuizResultNotificationRepository;
    expect($repository->save($model))->toBe($model);
});
