<?php

declare(strict_types=1);

namespace App\Rules\V1;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ExactlyOneCorrectOption implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_array($value)) {
            $fail('Options must be an array.');

            return;
        }
        $correct = 0;
        foreach ($value as $option) {
            if (is_array($option) && in_array($option['is_correct'] ?? null, [true, 1, '1'], true)) {
                $correct++;
            }
        }
        if ($correct !== 1) {
            $fail('Each question must have exactly one correct option.');
        }
    }
}
