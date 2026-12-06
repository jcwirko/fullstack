<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Quiz */
class QuizResource extends JsonResource
{
    /** @return array<string,mixed> */
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'title' => $this->title, 'questions_count' => $this->whenCounted('questions'), 'questions' => QuestionResource::collection($this->whenLoaded('questions'))];
    }
}
