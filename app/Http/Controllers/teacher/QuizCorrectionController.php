<?php

namespace App\Http\Controllers\teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use Illuminate\Support\Facades\DB;


class QuizCorrectionController extends Controller
{
    public function index()
    {
        
        // جيب كل الاختبارات التابعة للمدرس الحالي
        $teacherId = auth()->id();
        $quizzes = QuizAttempt::where('school_id', $teacherId)
                              ->where('is_submitted', 0)
                              ->whereNotNull('submitted_at')
                              ->get();

        return view('teacher.quizzes.correction.index', compact('quizzes'));
    }
 

    public function details($quizId, $attemptId)
    {
        $attempt = QuizAttempt::with('learner', 'quiz')->findOrFail($attemptId);
        
        $answers = QuizAttemptAnswer::with(['question' => function($query) {
            $query->select('id', 'quiz_id', 'type', 'question_text', 'choices_json', 'answer_key_json', 'points');
        }])
        ->where('quiz_attempt_id', $attemptId)
        ->get();

        return view('teacher.quizzes.correction.details', compact('attempt', 'answers', 'quizId','attemptId'));
    }
    

    public function submitCorrection(Request $request, $quizId, $attemptId)
    {
        $request->validate([
            'answers' => 'required|array',
            'answers.*.score' => 'required|numeric|min:0',
            'answers.*.feedback' => 'nullable|string|max:1000',
        ]);
        
        DB::beginTransaction();
        
        try {
            $totalScore = 0;
            
            foreach ($request->answers as $answerId => $correction) {
                $answer = QuizAttemptAnswer::findOrFail($answerId);
                
                // تحديث النقاط والـ feedback
                $answer->update([
                    'score' => $correction['score'],
                    'feedback' => $correction['feedback'] ?? null,
                    'is_correct' => $correction['is_correct'] ?? null,
                ]);
                
                $totalScore += $correction['score'];
            }
            
            // تحديث النتيجة الإجمالية للمحاولة
            $attempt = QuizAttempt::findOrFail($attemptId);
            $attempt->update([
                'score' => $totalScore,
                'is_submitted' => true,
            ]);
            
            DB::commit();
            
            return redirect()->route('teacher.quizzes.correction')->with('success', 'تم تصحيح الاختبار بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء حفظ التصحيح: ' . $e->getMessage());
        }
    }




}
