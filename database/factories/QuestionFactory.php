<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Question> */
class QuestionFactory extends Factory
{
    /** @return array<string,mixed> */
    public function definition(): array
    {
        return ['quiz_id' => Quiz::factory(), 'text' => fake()->sentence().'?', 'explanation' => fake()->sentence()];
    }
}
