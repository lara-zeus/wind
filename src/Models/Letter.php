<?php

namespace LaraZeus\Wind\Models;

use Database\Factories\LetterFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use LaraZeus\Wind\WindPlugin;

/**
 * @property string $name
 * @property string $email
 * @property int $department_id
 * @property string $title
 * @property string $message
 * @property string $status
 * @property ?string $reply_message
 * @property ?string $reply_title
 */
class Letter extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    protected static function newFactory(): LetterFactory
    {
        return LetterFactory::new();
    }

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        /** @var class-string<Department> $model */
        $model = WindPlugin::getModel('Department');

        return $this->belongsTo($model);
    }

    public function getReplyTitleAttribute(): string
    {
        return $this->reply_title ?? __('zeus-wind::wind.re') . ': ' . $this->title;
    }
}
