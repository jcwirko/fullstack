<?php

declare(strict_types=1);

namespace App\Http\Requests\V1;

use App\Models\Quiz;
use App\Rules\V1\ExactlyOneCorrectOption;
use Illuminate\Foundation\Http\FormRequest;

class StoreQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Quiz::class) ?? false;
    }

    /** @return array{title:string,questions:list<array{text:string,explanation:string,options:list<array{text:string,is_correct:bool|int|string}>}>} */
    public function quizData(): array
    {
        /** @var array{title:string,questions:list<array{text:string,explanation:string,options:list<array{text:string,is_correct:bool|int|string}>}>} $data */
        $data = $this->validated();

        return $data;
    }

    /** @return array<string,list<mixed>> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'], 'questions' => ['required', 'array', 'list', 'min:1'],
            'questions.*' => ['required', 'array:text,explanation,options'],
            'questions.*.text' => ['required', 'string'], 'questions.*.explanation' => ['required', 'string'],
            'questions.*.options' => ['required', 'array', 'list', 'min:2', new ExactlyOneCorrectOption],
            'questions.*.options.*' => ['required', 'array:text,is_correct'],
            'questions.*.options.*.text' => ['required', 'string'], 'questions.*.options.*.is_correct' => ['required', 'boolean'],
        ];
    }
}
