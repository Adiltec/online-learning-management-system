<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** One student in one course. Progress and the certificate are worked out here. */
class Enrolment extends Model
{
    protected $fillable = ['user_id', 'course_id'];

    protected $casts = ['completed_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class)->latest('id');
    }

    /** @return Collection<int, int> ids of the finished lessons */
    public function finishedLessons(): Collection
    {
        return Lesson::where('course_id', $this->course_id)->whereHas('finishedBy', fn ($q) => $q->whereKey($this->user_id))->pluck('id');
    }

    public function progress(): int
    {
        $all = $this->course->lessons()->count();

        return $all ? intdiv(100 * $this->finishedLessons()->count(), $all) : 0;
    }

    /** Issues the certificate once every lesson is finished and the quiz, if there is one, is passed. */
    public function completeIfReady(): void
    {
        $passed = ! $this->course->questions()->exists() || $this->attempts()->where('passed', true)->exists();
        if ($this->completed_at || $this->progress() < 100 || ! $passed) {
            return;
        }
        // The condition keeps the first certificate when two requests arrive at the same moment.
        static::whereKey($this->id)->whereNull('completed_at')->update([
            'completed_at' => now(), 'certificate' => 'C-'.Str::upper(Str::random(12)),
        ]);
        $this->refresh();
    }
}
