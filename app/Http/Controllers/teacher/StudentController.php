<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\User;



class StudentController extends Controller
{
    public function index()
    {
        $students = User::whereHas('enrollments.course', function ($query) {
                $query->where('teacher_id', auth()->id());
            })
            ->with(['enrollments.course'])
            ->paginate(15); // عدد العناصر في كل صفحة
            

        $mostPopularCourse = Course::where('teacher_id', auth()->id())
            ->select('id', 'title', 'slug')
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->first();


        return view('teacher.students.index', compact('students','mostPopularCourse'));
    }

    
 
    
}

