<?php

namespace App\Http\Controllers;

use App\Models\AiJob;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'courses' => Course::coursesCount(),
            'lessons' => Lesson::lessonsCount(),
            'teachers' => User::teachersCount(),
            'students' => User::studentsCount(),
        ];

        $latestCourses = Schema::hasTable('courses')
            ? Course::with(['teacher.profile', 'lessons'])
                ->where('status', 'published')
                ->latest()
                ->take(4)
                ->get()
            : collect();
 
        
        $teachers = User::where('role', 'teacher')
            ->whereHas('courses')
            ->latest()
            ->take(4)
            ->get();

        return view('welcome', [
            'stats' => $stats,
            'latestCourses' => $latestCourses,
            'teachers' => $teachers,
        ]);
    }

    

    public function showAllTeachers()
    {
        $query = User::where('role', 'teacher')->with('profile');

        if (request()->has('q') && request('q')) {
            $search = request('q');
            $query->where('name', 'like', '%' . $search . '%');
        }

        $teachers = $query->latest()->paginate(16);

        return view('student.teacher.allTeacher', compact('teachers'));
    }
    

    // ما شغال 
    public function showTeacherCourses($teacherId)
    {
        $teacher = User::where('role', 'teacher')->with('profile')->findOrFail($teacherId);

        $courses = Course::where('teacher_id', $teacher->id)
            ->where('status', 'published')
            ->latest()
            ->paginate(16);

        return view('student.teacher.detailsCourses', [
            'teacher' => $teacher,
            'courses' => $courses,
        ]);
    }

    
}
