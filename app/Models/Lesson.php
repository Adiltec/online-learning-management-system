<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lesson extends Model
{
    protected $fillable = ['title', 'body', 'video_url', 'position'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /** The students who finished this lesson. */
    public function finishedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
