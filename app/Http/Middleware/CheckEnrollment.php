<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;

class CheckEnrollment
{
    /**
     * التحقق من تسجيل المستخدم في الكورس
     */
    public function handle(Request $request, Closure $next)
    {
        // التحقق من المستخدم المصادق
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'يجب تسجيل الدخول أولاً');
        }

        // محاولة استخراج معرف الكورس من الطلب الحالي
        $courseId = $this->getCourseIdFromRequest($request);
        
        if (!$courseId) {
            abort(404, 'لم يتم العثور على الكورس');
        }

        // التحقق من وجود الكورس في قاعدة البيانات
        if (!Course::where('id', $courseId)->exists()) {
            abort(404, 'الكورس غير موجود');
        }

        // التحقق من تسجيل المستخدم في الكورس
        $isEnrolled = DB::table('enrollments')
            ->where('user_id', $user->id)
            ->where('course_id', $courseId)
            ->exists();

        if (!$isEnrolled) {
            // إذا لم يكن مسجلاً، يمكن توجيهه لصفحة التسجيل أو عرض رسالة
            $course = Course::find($courseId);
            return redirect()->route('courses.show', $course)
                ->with('warning', 'يجب التسجيل في الكورس أولاً لمشاهدة المحتوى');
        }

        // تمرير الطلب مع إضافة معلومات الكورس للطلب
        $request->attributes->set('course_id', $courseId);
        
        return $next($request);
    }

    /**
     * استخراج معرف الكورس من الطلب بناءً على الراوت الحالي
     */
    private function getCourseIdFromRequest(Request $request): ?int
    {
        // 1. الحالة الأولى: الراوت فيه course و lesson
        // Route: /courses/{course}/lessons/{lesson}
        if ($request->route('course') && $request->route('lesson')) {
            $course = $request->route('course');
            
            // إذا كان كائن Course
            if ($course instanceof \App\Models\Course) {
                return $course->id;
            }
            
            // إذا كان رقم
            if (is_numeric($course)) {
                return (int) $course;
            }
            
            // إذا كان غير ذلك، نحاول الحصول على الـ id من الـ lesson
            $lesson = $request->route('lesson');
            
            if ($lesson instanceof \App\Models\Lesson) {
                return $lesson->course_id;
            }
            
            if (is_numeric($lesson)) {
                $lessonRecord = Lesson::find($lesson);
                return $lessonRecord ? $lessonRecord->course_id : null;
            }
        }
        
        // 2. الحالة الثانية: جميع الراوتات التي فيها quiz فقط
        // Routes: 
        // - /quizzes/{quiz}/start
        // - /quizzes/{quiz}/attempts/{attempt}
        // - /quizzes/{quiz}/attempts/{attempt}/submitAi
        // - /quizzes/{quiz}/attempts/{attempt}/submit
        // - /quizzes/{quiz}/attempts/{attempt}/result
        if ($request->route('quiz')) {
            $quiz = $request->route('quiz');
            
            if ($quiz instanceof \App\Models\Quiz) {
                // إذا كان كائن Quiz، نتحقق من علاقته بالدرس ثم الكورس
                if ($quiz->relationLoaded('lesson')) {
                    return $quiz->lesson->course_id;
                }
                
                // إذا لم تكن العلاقة محملة، نحملها
                $quiz->load('lesson.course');
                return $quiz->lesson->course_id ?? null;
            }
            
            // إذا كان رقم، نبحث في قاعدة البيانات
            if (is_numeric($quiz)) {
                // طريقة 1: استخدام المودل
                $quizRecord = Quiz::with('lesson.course')->find($quiz);
                if ($quizRecord && $quizRecord->lesson) {
                    return $quizRecord->lesson->course_id;
                }
                
                // طريقة 2: استخدام كويري مباشر
                $courseId = DB::table('quizzes')
                    ->join('lessons', 'quizzes.lesson_id', '=', 'lessons.id')
                    ->where('quizzes.id', $quiz)
                    ->value('lessons.course_id');
                    
                return $courseId;
            }
        }
        
        // 3. محاولة من باراميترات إضافية
        // إذا كان هناك course_id في الـ query parameters
        if ($request->has('course_id')) {
            $courseId = $request->query('course_id');
            if (is_numeric($courseId)) {
                return (int) $courseId;
            }
        }
        
        // 4. إذا فشل كل شيء، نحاول من الـ URL
        $path = $request->path();
        
        // محاولة استخراج course_id من الـ URL pattern
        if (preg_match('/courses\/(\d+)/', $path, $matches)) {
            return (int) $matches[1];
        }
        
        return null;
    }
}