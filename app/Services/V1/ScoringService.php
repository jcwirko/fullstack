<?php

declare(strict_types=1);

namespace App\Services\V1;

use InvalidArgumentException;

class ScoringService
{
    /** @return array{correct_count:int,total:int,percentage:float,performance_message:string} */
    public function calculate(int $correct, int $total): array
    {
        if ($total < 1 || $correct < 0 || $correct > $total) {
            throw new InvalidArgumentException('Invalid score counters.');
        }
        $percentage = $correct / $total * 100;

        return ['correct_count' => $correct, 'total' => $total, 'percentage' => round($percentage, 2),
            'performance_message' => match (true) {
                $percentage >= 80 => 'Excellent',$percentage >= 50 => 'Good effort',default => 'Keep practicing'
            }];
    }
}
