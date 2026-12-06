<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use App\Enums\AttemptStatus;
use App\Models\Attempt;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Attempt */
class AttemptResource extends JsonResource
{
    /** @return array<string,mixed> */
    public function toArray(Request $request): array
    {
        $data = (new AttemptSummaryResource($this->resource))->toArray($request);
        $data['answers'] = $this->when($this->status === AttemptStatus::Completed, fn () => AnswerResource::collection($this->answers));

        return $data;
    }
}
