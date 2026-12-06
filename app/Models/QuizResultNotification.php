<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationStatus;
use Carbon\CarbonImmutable;
use Database\Factories\QuizResultNotificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $attempt_id
 * @property NotificationStatus $status
 * @property string|null $last_error
 * @property CarbonImmutable|null $processing_at
 * @property CarbonImmutable|null $sent_at
 * @property Attempt $attempt
 */
class QuizResultNotification extends Model
{
    /** @use HasFactory<QuizResultNotificationFactory> */
    use HasFactory;

    /** @return array<string,string> */
    protected function casts(): array
    {
        return ['status' => NotificationStatus::class, 'processing_at' => 'immutable_datetime', 'sent_at' => 'immutable_datetime'];
    }

    /** @return BelongsTo<Attempt, $this> */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }
}
