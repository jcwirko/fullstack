<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Question */
class QuestionResource extends JsonResource
{
    /** @return array<string,mixed> */
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'text' => $this->text, 'options' => OptionResource::collection($this->whenLoaded('options'))];
    }
}
