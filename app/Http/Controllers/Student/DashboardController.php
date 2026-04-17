<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuizAttempt;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $quizAttempts = QuizAttempt::where('learner_id', $user->id)
            ->whereNotNull('submitted_at')
            ->get();

        return view('student.dashboard', [
            'quizAttempts' => $quizAttempts,
            'user' => $user,
        ]);
    }



}

