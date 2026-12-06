<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StatisticsResource extends JsonResource
{
    /** @var array{total_attempts:int,completed_attempts:int,average_percentage:float|null} */
    public $resource;

    /** @return array<string,mixed> */
    public function toArray(Request $request): array
    {
        return ['total_attempts' => $this->resource['total_attempts'], 'completed_attempts' => $this->resource['completed_attempts'], 'average_percentage' => $this->resource['average_percentage']];
    }
}
