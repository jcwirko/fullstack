<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\OptionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $question_id
 * @property string $text
 * @property bool $is_correct
 */
class Option extends Model
{
    /** @use HasFactory<OptionFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = ['text', 'is_correct'];

    /** @var list<string> */
    protected $hidden = ['is_correct'];

    /** @return array<string,string> */
    protected function casts(): array
    {
        return ['is_correct' => 'boolean'];
    }

    /** @return BelongsTo<Question, $this> */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
