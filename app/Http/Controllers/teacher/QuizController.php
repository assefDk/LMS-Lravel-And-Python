<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Lesson;

class QuizController extends Controller
{
    public function index($lesson_id)
    {
        $quizzes = Quiz::where('lesson_id', $lesson_id)->latest()->get();
        $lesson_name = Lesson::whereId($lesson_id)->value('title');

        return view('teacher.quizzes.index', compact('quizzes', 'lesson_id', 'lesson_name'));
    }

    public function create($lesson_id)
    {
        return view('teacher.quizzes.create', compact('lesson_id'));
    }

    public function store(Request $request)
    {
        // تخزين اختبار جديد في قاعدة البيانات المرتبط بدرس
        $request->validate([
            'title' => 'required|string|max:255',
            'time_limit' => 'nullable|integer|min:1',
            'auto_grading' => 'nullable|boolean',
        ]);

        $quiz = Quiz::create([
            'lesson_id' => $request->lesson_id,
            'title' => $request->title,
            'time_limit' => $request->time_limit,
            'auto_grading' => $request->has('auto_grading') ? true : false,
        ]);

        return redirect()->route('teacher.quizzes.index', $request->lesson_id)->with('success', 'تم إنشاء الاختبار بنجاح');
    }

    public function edit($quiz_id)
    {
        // عرض نموذج تعديل اختبار
        $quiz = Quiz::findOrFail($quiz_id);
        return view('teacher.quizzes.edit', compact('quiz'));
    }

    public function update(Request $request, $quiz_id)
    {
        // تحديث بيانات اختبار
        $request->validate([
            'title' => 'required|string|max:255',
            'time_limit' => 'nullable|integer|min:1',
            'auto_grading' => 'nullable|boolean',
        ]);

        $quiz = Quiz::findOrFail($quiz_id);

        $quiz->update([
            'title' => $request->title,
            'time_limit' => $request->time_limit,
            'auto_grading' => $request->has('auto_grading') ? true : false,
        ]);

        return redirect()->route('teacher.quizzes.index', $quiz->lesson_id)->with('success', 'تم تحديث بيانات الاختبار بنجاح');
    }

    public function destroy($quiz_id)
    {
        // حذف اختبار
        $quiz = Quiz::findOrFail($quiz_id);
        $lesson_id = $quiz->lesson_id;
        $quiz->delete();

        return redirect()->route('teacher.quizzes.index', $lesson_id)->with('success', 'تم حذف الاختبار بنجاح');
    }

    
}
