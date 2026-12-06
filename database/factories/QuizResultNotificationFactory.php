<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\NotificationStatus;
use App\Models\Attempt;
use App\Models\QuizResultNotification;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<QuizResultNotification> */
class QuizResultNotificationFactory extends Factory
{
    /** @return array<string,mixed> */
    public function definition(): array
    {
        return ['attempt_id' => Attempt::factory(), 'status' => NotificationStatus::Pending];
    }
}
