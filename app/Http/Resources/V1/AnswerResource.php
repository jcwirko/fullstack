<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use App\Models\AttemptAnswer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AttemptAnswer */
class AnswerResource extends JsonResource
{
    /** @return array<string,mixed> */
    public function toArray(Request $request): array
    {
        $correct = $this->question->options->firstWhere('is_correct', true);

        return ['question_id' => $this->question_id, 'question' => $this->question->text, 'selected_option' => OptionResource::make($this->option),
            'correct_option' => OptionResource::make($correct), 'is_correct' => $this->is_correct, 'explanation' => $this->question->explanation];
    }
}
