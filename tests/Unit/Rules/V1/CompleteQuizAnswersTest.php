<?php

use App\Contracts\Repositories\V1\QuizRepositoryInterface;
use App\Models\Attempt;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Rules\V1\CompleteQuizAnswers;
use Illuminate\Database\Eloquent\Collection;

test('validates the complete answer set against the quiz', function (mixed $input, bool $valid) {
    $quiz = new Quiz;
    $quiz->id = 1;
    $question = new Question;
    $question->id = 2;
    $option = new Option;
    $option->id = 3;
    $question->setRelation('options', new Collection([$option]));
    $quiz->setRelation('questions', new Collection([$question]));
    $attempt = new Attempt;
    $attempt->setRelation('quiz', $quiz);
    $repository = Mockery::mock(QuizRepositoryInterface::class);
    if (is_array($input)) {
        $repository->shouldReceive('detail')->once()->with($quiz)->andReturn($quiz);
    } else {
        $repository->shouldNotReceive('detail');
    }
    $errors = [];
    (new CompleteQuizAnswers($attempt, $repository))->validate('answers', $input, function (string $message) use (&$errors): void {
        $errors[] = $message;
    });
    expect($errors === [])->toBe($valid);
})->with([
    'valid' => [[['question_id' => 2, 'option_id' => 3]], true],
    'not array' => ['invalid', false], 'missing' => [[], false],
    'too many' => [[['question_id' => 2, 'option_id' => 3], ['question_id' => 2, 'option_id' => 3]], false],
    'malformed' => [['invalid'], false], 'missing keys' => [[['question_id' => 2]], false],
    'non scalar' => [[['question_id' => [], 'option_id' => 3]], false],
    'foreign question' => [[['question_id' => 7, 'option_id' => 3]], false],
    'foreign option' => [[['question_id' => 2, 'option_id' => 7]], false],
]);

test('rejects duplicate question ids even when answer count matches', function () {
    $quiz = new Quiz;
    $quiz->id = 1;
    $questions = new Collection;
    foreach ([2, 4] as $id) {
        $question = new Question;
        $question->id = $id;
        $option = new Option;
        $option->id = 3;
        $question->setRelation('options', new Collection([$option]));
        $questions->push($question);
    }
    $quiz->setRelation('questions', $questions);
    $attempt = new Attempt;
    $attempt->setRelation('quiz', $quiz);
    $repository = Mockery::mock(QuizRepositoryInterface::class);
    $repository->shouldReceive('detail')->once()->andReturn($quiz);
    $errors = [];
    (new CompleteQuizAnswers($attempt, $repository))->validate('answers', [['question_id' => 2, 'option_id' => 3], ['question_id' => 2, 'option_id' => 3]], function ($message) use (&$errors) {
        $errors[] = $message;
    });
    expect($errors)->not->toBeEmpty();
});
