<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Label extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'color'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
