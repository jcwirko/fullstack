<?php

use App\Services\V1\ScoringService;

test('calculates scores and messages without rounding the threshold', function (int $correct, int $total, float $percentage, string $message) {
    $result = (new ScoringService)->calculate($correct, $total);
    expect($result)->toBe(['correct_count' => $correct, 'total' => $total, 'percentage' => $percentage, 'performance_message' => $message]);
})->with([
    [0, 5, 0.0, 'Keep practicing'], [5, 5, 100.0, 'Excellent'],
    [4, 5, 80.0, 'Excellent'], [1, 2, 50.0, 'Good effort'],
    [3, 7, 42.86, 'Keep practicing'], [79, 100, 79.0, 'Good effort'],
    [79999, 100000, 80.0, 'Good effort'], [49999, 100000, 50.0, 'Keep practicing'],
]);

test('rejects impossible score counters', function (int $correct, int $total) {
    expect(fn () => (new ScoringService)->calculate($correct, $total))->toThrow(InvalidArgumentException::class);
})->with([[-1, 5], [6, 5], [0, 0]]);
