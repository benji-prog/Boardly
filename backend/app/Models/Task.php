<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Task extends Model
{
    public const PRIORITIES = ['low', 'medium', 'high', 'urgent'];

    protected $fillable = ['title', 'description', 'priority', 'due_date'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date:Y-m-d',
            'completed_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function column(): BelongsTo
    {
        return $this->belongsTo(BoardColumn::class, 'column_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * A kapcsolótáblák a project_id-t is tárolják (összetett idegen kulcs),
     * ezért íráskor mindig át kell adni: syncWithPivotValues($ids, ['project_id' => ...]).
     */
    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(Label::class, 'task_labels');
    }

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'task_assignees')->withPivot('assigned_at');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->orderBy('created_at');
    }

    /**
     * A befejezési idő mindig az oszlop is_done jelzőjét követi: kész oszlopban kitöltött,
     * máshol üres. Így a completed_at és az is_done minden mentés után összhangban van.
     */
    protected static function booted(): void
    {
        static::saving(function (Task $task) {
            $done = (bool) BoardColumn::whereKey($task->column_id)->value('is_done');
            $task->completed_at = $done ? ($task->completed_at ?? now()) : null;
        });
    }

    /** A határidő csak dátum, időpont nélkül kerül tárolásra (minden adatbázis-kezelőn azonos alakban). */
    public function setDueDateAttribute($value): void
    {
        $this->attributes['due_date'] = $value ? Carbon::parse($value)->toDateString() : null;
    }
}
