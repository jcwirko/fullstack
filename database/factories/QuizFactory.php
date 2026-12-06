<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Quiz> */
class QuizFactory extends Factory
{
    /** @return array<string,mixed> */
    public function definition(): array
    {
        return ['title' => fake()->sentence(3)];
    }
}
