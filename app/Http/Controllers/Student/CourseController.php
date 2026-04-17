<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class CourseController extends Controller
{
    public function showAllCourses(Request $request)
    {
        $query = Course::where('status', 'published');

        if ($search = $request->input('q')) {
            $query->where('title', 'LIKE', '%' . $search . '%');
        }

        $courses = $query->latest()->get();

        return view('student.courses.index', [
            'courses' => $courses,
        ]);
    }

    // public function showDetailsCourses($id)
    // {
    //     $course = Course::with(['teacher', 'lessons'])->findOrFail($id);
        
    //     // dd($course->teacher_id);
    //     return view('student.courses.details', [
    //         'course' => $course,
    //     ]);
    // }
    public function showDetailsCourses($id)
    {
        $course = Course::with(['teacher', 'lessons'])->findOrFail($id);

        $isEnrolled = false;

        if (Auth::check()) {
            $isEnrolled = DB::table('enrollments')
                ->where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->exists();
        }

        return view('student.courses.details', [
            'course'     => $course,
            'isEnrolled' => $isEnrolled,
        ]);
    }

    public function enroll($courseId)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401);
        }

        $course = Course::findOrFail($courseId);

        // منع الاشتراك المكرر
        Enrollment::firstOrCreate([
            'user_id'   => $user->id,
            'course_id' => $course->id,
        ]);

        return redirect()
            ->route('courses.show', $course->id) // 👈 نفس صفحة التفاصيل
            ->with('success', 'تم الاشتراك في الدورة بنجاح!');
    }

    public function showLesson($courseId, $lessonId)
    {
        $course = Course::with(['teacher', 'lessons'])->findOrFail($courseId);
        $lesson = $course->lessons()->findOrFail($lessonId);

        $quizzes = $lesson->quizzes()->get();

        return view('student.courses.lesson', [
            'course' => $course,
            'lesson' => $lesson,
            'quizzes' => $quizzes,
        ]);
    }


    


}
