<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AiJob;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $teacherId = $request->user()->id;

        $courses = Course::withCount('lessons')
            ->where('teacher_id', $teacherId)
            ->get();        

        $recentLessons = Lesson::with('course')
            ->whereHas('course', fn ($q) => $q->where('teacher_id', $teacherId))
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'courses' => $courses->count(),
            'lessons' => $recentLessons->count(),
        ];

        return view('teacher.dashboard', [
            'courses' => $courses,
            'stats' => $stats,
        ]);
    }
}





