<?php

declare(strict_types=1);

namespace App\Factories\V1;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Collection;

class QuizFactory
{
    /** @param array{title:string,questions:list<array{text:string,explanation:string,options:list<array{text:string,is_correct:bool|int|string}>}>} $data */
    public function make(array $data): Quiz
    {
        $quiz = new Quiz(['title' => $data['title']]);
        $questions = new Collection;
        foreach ($data['questions'] as $input) {
            $question = new Question(['text' => $input['text'], 'explanation' => $input['explanation']]);
            $options = new Collection;
            foreach ($input['options'] as $option) {
                $options->push(new Option($option));
            }
            $question->setRelation('options', $options);
            $questions->push($question);
        }
        $quiz->setRelation('questions', $questions);

        return $quiz;
    }
}
