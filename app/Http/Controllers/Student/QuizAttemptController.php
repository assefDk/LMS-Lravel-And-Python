<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuizAttempt;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAttemptAnswer;



use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;


class QuizAttemptController extends Controller
{

    public function start(Quiz $quiz)
    {
        $user = auth()->user();

        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'يجب تسجيل الدخول أولاً لبدء الاختبار.');
        }

        // dd($quiz);
        $schoolId = $quiz->lesson->course->teacher_id;


        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'learner_id' => $user->id,
            'school_id' => $schoolId, 
            'started_at' => now(),
        ]);

        return redirect()->route('quizzes.show', [
            'quiz' => $quiz->id,
            'attempt' => $attempt->id,
        ]);
    }
 

    // ال ai بدون كلمات مفتاحية 
    public function submitAi(Request $request, $quizId, $attemptId)
    {
        $attempt = QuizAttempt::where('id', $attemptId)
            ->where('quiz_id', $quizId)
            ->firstOrFail();
    
        if ($attempt->is_submitted) {
            return redirect()
                ->route('quizzes.result', [$quizId, $attemptId])
                ->with('warning', 'تم إنهاء الاختبار مسبقاً');
        }
    
        $answers = $request->input('answers', []);
        $timeEnded = $request->boolean('time_ended');
    
        DB::beginTransaction();
    
        try {
            $totalScore = 0;
    
            $questions = QuizQuestion::where('quiz_id', $quizId)
                ->get()
                ->keyBy('id');
    
            foreach ($answers as $questionId => $studentAnswer) {
    
                if (!isset($questions[$questionId])) {
                    continue;
                }
    
                $question = $questions[$questionId];
    
                $isCorrect = false;
                $score = 0;
                $similarityScore = null;
                $feedback = null;
    
                /* ================= MCQ ================= */
                if ($question->type === 'mcq') {
    
                    if ($studentAnswer === null) {
                        continue;
                    }
    
                    $answerKey = $question->answer_key_json;
    
                    if (is_string($answerKey)) {
                        $answerKey = json_decode($answerKey, true);
                    }
    
                    $correctIndex = $answerKey[0] ?? null;
    
                    if (
                        $correctIndex !== null &&
                        (string)$studentAnswer === (string)$correctIndex
                    ) {
                        $isCorrect = true;
                        $score = $question->points;
                    }
                }
    
                /* ================= TEXT ================= */
                if ($question->type === 'text') {
    
                    $studentAnswer = trim((string)$studentAnswer);
    
                    $rawAnswerKey = $question->answer_key_json;
    
                    $decoded = null;
                    if (is_string($rawAnswerKey)) {
                        $decoded = json_decode($rawAnswerKey, true);
                    }
    
                    $modelAnswer = is_array($decoded)
                        ? trim((string)($decoded['model_answer'] ?? ''))
                        : trim((string)$rawAnswerKey);
    
                    if ($studentAnswer === '') {
    
                        $isCorrect = false;
                        $score = 0;
                        $similarityScore = 0;
                        $feedback = 'الإجابة فارغة';
    
                    } else {
    
                        $result = $this->compareTextWithAI(
                            $studentAnswer,
                            $modelAnswer,
                            'ar'
                        );
    
                        // dd([
                        //     'student_answer' => $studentAnswer,
                        //     'model_answer'   => $modelAnswer,
                        //     'ai_result'      => $result,
                        // ]);

                        $similarityScore = $result['similarity_score'];
                        $feedback = $result['feedback'];
    
                        // 🔥 منطق ذكي: التشابه >= 50% يعتبر صحيح
                        $isCorrect = $result['is_correct'] || $similarityScore >= 50;
    
                        if ($isCorrect) {
                            $score = $question->points;
                        } elseif ($similarityScore >= 40) {
                            $score = round($question->points / 2);
                        } else {
                            $score = 0;
                        }
                    }
                }
    
                QuizAttemptAnswer::updateOrCreate(
                    [
                        'quiz_attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'answer' => $studentAnswer,
                        'is_correct' => $isCorrect,
                        'score' => $score,
                        'similarity_score' => $similarityScore,
                        'feedback' => $feedback,
                    ]
                );
    
                $totalScore += $score;
            }
    
            $attempt->update([
                'score' => $totalScore,
                'is_submitted' => true,
                'submitted_at' => now(),
                'time_ended' => $timeEnded,
            ]);
    
            DB::commit();
    
            return redirect()->route('quizzes.result', [$quizId, $attemptId]);
    
        } catch (\Throwable $e) {
            DB::rollBack();
    
            return back()->withErrors([
                'error' => 'حدث خطأ أثناء إنهاء الاختبار: ' . $e->getMessage()
            ]);
        }
    }

    
    
    private function compareTextWithAI(string $studentAnswer, string $modelAnswer, string $lang = 'ar'): array
    {
        // إذا كان AI service غير متوفر، استخدم fallback
        if (!config('services.ai.enabled', false)) {
            return $this->simpleTextComparison($studentAnswer, $modelAnswer, $lang);
        }
    
        try {
            $response = Http::timeout(30)->withHeaders([
                'Authorization' => 'Bearer ' . config('services.ai.key'),
                'Accept' => 'application/json',
            ])->post(
                config('services.ai.url') . '/v1/compare-text-answers',
                [
                    'student_answer' => $studentAnswer,
                    'model_answer' => $modelAnswer,
                    'lang' => $lang,
                ]
            );
    
            if (!$response->successful()) {
                \Log::warning('AI service failed', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                return $this->simpleTextComparison($studentAnswer, $modelAnswer, $lang);
            }
    
            $data = $response->json();
            
            return [
                'is_correct' => $data['is_correct'] ?? false,
                'similarity_score' => $data['similarity_score'] ?? 0,
                'feedback' => $data['feedback'] ?? 'لا توجد ملاحظات',
            ];
    
        } catch (\Throwable $e) {
            \Log::error('AI service error', ['error' => $e->getMessage()]);
            return $this->simpleTextComparison($studentAnswer, $modelAnswer, $lang);
        }
    }
    


    private function simpleTextComparison(string $studentAnswer, string $modelAnswer, string $lang = 'ar'): array
    {
        // مقارنة بسيطة بدون AI
        $studentAnswer = trim($studentAnswer);
        $modelAnswer = trim($modelAnswer);
        
        if (empty($studentAnswer)) {
            return [
                'is_correct' => false,
                'similarity_score' => 0,
                'feedback' => 'الإجابة فارغة',
            ];
        }
        
        if ($studentAnswer === $modelAnswer) {
            return [
                'is_correct' => true,
                'similarity_score' => 100,
                'feedback' => 'إجابة صحيحة تماماً',
            ];
        }
        
        // حساب نسبة التشابه البسيطة
        similar_text(strtolower($studentAnswer), strtolower($modelAnswer), $similarity);
        
        $isCorrect = $similarity >= 70;
        
        return [
            'is_correct' => $isCorrect,
            'similarity_score' => (int)$similarity,
            'feedback' => $isCorrect ? 'إجابة مقبولة' : 'الإجابة تحتاج إلى تحسين',
        ];
    }


    public function submit(Request $request, $quizId, $attemptId)
    {
        $attempt = QuizAttempt::where('id', $attemptId)
            ->where('quiz_id', $quizId)
            ->firstOrFail();

        if ($attempt->is_submitted) {
            return back()->with('warning', 'تم إنهاء الاختبار مسبقاً');
        }

        $answers = $request->input('answers', []);
        $timeEnded = $request->boolean('time_ended');

        DB::beginTransaction();

        try {
            $totalScore = 0;

            $questions = QuizQuestion::where('quiz_id', $quizId)
                ->get()
                ->keyBy('id');

            foreach ($answers as $questionId => $answer) {

                if (!isset($questions[$questionId])) {
                    continue;
                }

                QuizAttemptAnswer::updateOrCreate(
                    [
                        'quiz_attempt_id' => $attempt->id,
                        'question_id' => $questionId,
                    ],
                    [
                        'answer' => $answer,
                    ]
                );
            }

            $attempt->update([
                'score' => $totalScore,
                'is_submitted' => false,
                'submitted_at' => now(),
                'time_ended' => $timeEnded,
            ]); 

            DB::commit();

            return redirect()->route('dashboard')
                ->with('info', 'تم إنهاء الاختبار وسيتم تصحيح الاختبار من قبل المدرس/ة في أقرب وقت.');

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors([
                'error' => 'حصل خطأ: ' . $e->getMessage()
            ]);
        }
    }





    
}
