<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use App\Models\Attempt;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Attempt */
class AttemptSummaryResource extends JsonResource
{
    /** @return array<string,mixed> */
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'quiz' => QuizResource::make($this->whenLoaded('quiz')),
            'status' => $this->status->value, 'correct_count' => $this->correct_count, 'total' => $this->total,
            'percentage' => $this->percentage, 'performance_message' => $this->performance_message, 'completed_at' => $this->completed_at?->toISOString(),
            'notification' => $this->whenLoaded('notification', fn () => $this->notification === null ? null : ['status' => $this->notification->status->value, 'sent_at' => $this->notification->sent_at?->toISOString()])];
    }
}
