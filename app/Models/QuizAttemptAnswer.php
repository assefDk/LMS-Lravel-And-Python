<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAttemptAnswer extends Model
{
    use HasFactory;

    protected $table = 'quiz_attempt_answers';

    protected $fillable = [
        'quiz_attempt_id',
        'question_id',
        'answer',
        'is_correct',
        'score',
        'similarity_score',
        'feedback',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'score' => 'integer',
        'similarity_score' => 'integer',
    ];

    /* ================= Relationships ================= */

    // الربط مع المحاولة
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class, 'quiz_attempt_id');
    }

    // الربط مع السؤال
    public function question(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class, 'question_id');
    }

    /* ================= Helpers ================= */

    // هل الإجابة صحيحة؟
    public function isCorrect(): bool
    {
        return $this->is_correct === true;
    }
}
