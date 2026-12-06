<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Option;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AttemptAnswer> */
class AttemptAnswerFactory extends Factory
{
    /** @return array<string,mixed> */
    public function definition(): array
    {
        return ['attempt_id' => Attempt::factory(), 'question_id' => Question::factory(), 'option_id' => Option::factory(), 'is_correct' => false];
    }
}
