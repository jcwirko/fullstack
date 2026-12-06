<?php

use App\Rules\V1\ExactlyOneCorrectOption;

test('accepts exactly one correct option', function () {
    $errors = [];
    (new ExactlyOneCorrectOption)->validate('options', [['is_correct' => true], ['is_correct' => false]], function ($m) use (&$errors) {
        $errors[] = $m;
    });
    expect($errors)->toBeEmpty();
});
test('rejects missing multiple or malformed correct options', function (mixed $options) {
    $errors = [];
    (new ExactlyOneCorrectOption)->validate('options', $options, function ($m) use (&$errors) {
        $errors[] = $m;
    });
    expect($errors)->not->toBeEmpty();
})->with([[[]], [[['is_correct' => false]]], [[['is_correct' => true], ['is_correct' => true]]], ['invalid']]);
