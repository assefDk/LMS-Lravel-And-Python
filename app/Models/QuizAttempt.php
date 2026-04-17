<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'learner_id',
        'school_id',
        'score',
        'started_at',
        'submitted_at',
        'is_submitted',
        'time_ended',
    ];

    protected $casts = [
        'score' => 'integer',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'is_submitted' => 'boolean',
        'time_ended' => 'boolean',
    ];

    /* ================= Relationships ================= */

    // الاختبار
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    // الطالب
    public function learner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'learner_id');
    }

    // المدرس
    public function school(): BelongsTo
    {
        return $this->belongsTo(User::class, 'school_id');
    }

    // إجابات الأسئلة
    public function answers(): HasMany
    {
        return $this->hasMany(QuizAttemptAnswer::class);
    }

    /* ================= Helpers ================= */

    // هل المحاولة منتهية؟
    public function isFinished(): bool
    {
        return $this->is_submitted === true;
    }

    // هل انتهى الوقت؟
    public function endedByTime(): bool
    {
        return $this->time_ended === true;
    }
    
}
