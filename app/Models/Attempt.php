<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AttemptStatus;
use Carbon\CarbonImmutable;
use Database\Factories\AttemptFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $user_id
 * @property int $quiz_id
 * @property AttemptStatus $status
 * @property int|null $correct_count
 * @property int|null $total
 * @property float|null $percentage
 * @property string|null $performance_message
 * @property CarbonImmutable|null $completed_at
 * @property Quiz $quiz
 * @property User $user
 * @property Collection<int, AttemptAnswer> $answers
 * @property QuizResultNotification|null $notification
 */
class Attempt extends Model
{
    /** @use HasFactory<AttemptFactory> */
    use HasFactory;

    /** @return array<string,string> */
    protected function casts(): array
    {
        return ['status' => AttemptStatus::class, 'percentage' => 'float', 'completed_at' => 'immutable_datetime'];
    }

    /** @return BelongsTo<Quiz, $this> */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<AttemptAnswer, $this> */
    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class)->orderBy('id');
    }

    /** @return HasOne<QuizResultNotification, $this> */
    public function notification(): HasOne
    {
        return $this->hasOne(QuizResultNotification::class);
    }
}
