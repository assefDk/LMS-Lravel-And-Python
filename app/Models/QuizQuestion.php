<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class QuizQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'type',
        'question_text',
        'choices_json',
        'answer_key_json',
        'points',
    ];

    protected $casts = [
        'choices_json' => 'array',
        'answer_key_json' => 'array',
    ];
    

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }
    public function attemptAnswers(): HasMany
    {
        return $this->hasMany(QuizAttemptAnswer::class, 'question_id');
    }
    
}
