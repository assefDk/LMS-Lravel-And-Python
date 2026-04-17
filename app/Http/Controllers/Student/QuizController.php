<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuizAttempt;
use App\Models\Quiz;


class QuizController extends Controller
{
    public function show(Quiz $quiz, QuizAttempt $attempt)
    {
        $questions = $quiz->questions;
        // dd($questions);
        return view('student.quizzes.show', compact('quiz', 'attempt', 'questions'));
    }

    public function result($quizId, $attemptId)
    {
        $quiz = Quiz::with(['questions' => function($query) {
            // استخدم id أو created_at بدلاً من order
            $query->orderBy('id', 'asc');  // <--- التعديل هنا
            // أو: $query->orderBy('created_at', 'asc');
        }])->findOrFail($quizId);
        
        $attempt = QuizAttempt::with('answers')->findOrFail($attemptId);
        
        $maxScore = $quiz->questions->sum('points');
        
        return view('student.quizzes.result', [
            'quiz' => $quiz,
            'attempt' => $attempt,
            'questions' => $quiz->questions,
            'maxScore' => $maxScore,
        ]);
    }


}
