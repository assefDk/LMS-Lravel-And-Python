<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Quiz;

class QuizQuestionController extends Controller
{
    public function index($quiz_id)
    {
        // عرض جميع الأسئلة الخاصة بالاختبار المحدد
        // TODO: استبدل "QuizQuestion" باسم موديل السؤال الفعلي المرتبط بالاختبار (مثلاً: Question)
        $quiz = Quiz::findOrFail($quiz_id);
        $questions = $quiz->questions; // يفترض وجود علاقة questions في موديل Quiz

        return view('teacher.questions.index', compact('quiz', 'questions'));
    }

    public function createAi($quiz_id)
    {
        // عرض نموذج إضافة سؤال جديد للاختبار
        $quiz = Quiz::findOrFail($quiz_id);
        return view('teacher.questions.createAi', compact('quiz'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:mcq,text',
        ]);

        $baseUrl = config('services.ai.base_url');
        $apiKey  = config('services.ai.key');

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
        ])->post($baseUrl . '/v1/generate-question', [
            'question_text' => $request->question_text,
            'type' => $request->type,
            'lang' => 'ar',
        ]);

        if ($response->failed()) {
            return response()->json([
                'message' => 'فشل الاتصال بسيرفر الذكاء الاصطناعي',
                'error' => $response->body(),
            ], 500);
        }

        return $response->json();
    }

    // for test
    // public function generate(Request $request)
    // {
    //     $response = Http::withHeaders([
    //         'X-API-KEY' => config('services.ai.key'),
    //     ])->post(
    //         config('services.ai.base_url') . '/v1/generate-question',
    //         [
    //             'question_text' => $request->question_text,
    //             'type' => $request->type,
    //             'lang' => 'ar',
    //         ]
    //     );

    //     // 2️⃣ نعرض الرد الخام
    //     dd([
    //         'status' => $response->status(),
    //         'body' => $response->body(),
    //         'json' => $response->json(),
    //     ]);
    // }

 
    

    public function create($quiz_id)
    {
        // عرض نموذج إضافة سؤال جديد للاختبار
        $quiz = Quiz::findOrFail($quiz_id);
        return view('teacher.questions.create', compact('quiz'));
    }

    public function store(Request $request, $quiz_id)
    {
        $quiz = Quiz::findOrFail($quiz_id);

        $validated = $request->validate([
            'type'            => 'required|in:mcq,text',
            'question_text'   => 'required|string',
            'choices_json'    => 'nullable|array',
            'choices_json.*'  => 'nullable|string',
            'answer_key_json' => 'nullable',
            'points'          => 'required|integer|min:1',
        ]);

        $choices = null;
        $answers = null;

        if ($validated['type'] === 'mcq') {
            // تنظيف جميع الخيارات من الفراغات وإزالة القيم الفارغة (كالـ null)
            $choices = collect($validated['choices_json'] ?? [])
                ->map(function ($c) {
                    // قد يكون $c null
                    return is_null($c) ? null : trim($c);
                })
                ->filter(function ($value) {
                    // القيمة غير فارغة تماما
                    return $value !== null && $value !== '';
                })
                ->values()
                ->toArray();

            if (count($choices) < 2) {
                return back()
                    ->withErrors(['choices_json' => 'يجب إدخال خيارين على الأقل'])
                    ->withInput();
            }

            // التأكد من وجود مؤشر الإجابة الصحيحة
            if (!array_key_exists('answer_key_json', $validated) || $validated['answer_key_json'] === null || $validated['answer_key_json'] === '') {
                return back()
                    ->withErrors(['answer_key_json' => 'يجب تحديد إجابة صحيحة واحدة على الأقل'])
                    ->withInput();
            }

            // المؤشر القادم غالباً ما يكون نص أو رقم (index)
            $answerIndex = $validated['answer_key_json'];

            // التأكد أن $answerIndex رقم صحيح وأنه يدل على خيار موجود (بعد التنظيف)
            if (!is_numeric($answerIndex) || !isset($choices[(int)$answerIndex])) {
                return back()
                    ->withErrors(['answer_key_json' => 'الإجابة المختارة غير صالحة'])
                    ->withInput();
            }

            $answers = [(int)$answerIndex];
        }

        if ($validated['type'] === 'text') {
            $answers = $validated['answer_key_json'] ?? null;
        }

        $quiz->questions()->create([
            'type'            => $validated['type'],
            'question_text'   => $validated['question_text'],
            'choices_json'    => $choices,
            'answer_key_json' => $answers,
            'points'          => $validated['points'],
        ]);

        return redirect()
            ->route('teacher.quiz_questions.index', $quiz_id)
            ->with('success', 'تم إضافة السؤال بنجاح');
    }



    public function edit($quiz_id, $question_id)
    {
        // عرض نموذج تعديل سؤال
        $quiz = Quiz::findOrFail($quiz_id);
        $question = $quiz->questions()->findOrFail($question_id); // يفترض وجود علاقة

        // dd($question);
        return view('teacher.questions.edit', compact('quiz', 'question'));
    }

    public function update(Request $request, $quiz_id, $question_id)
    {
        $quiz = Quiz::findOrFail($quiz_id);
        $question = $quiz->questions()->findOrFail($question_id);

        $validated = $request->validate([
            'type'            => 'required|in:mcq,text',
            'question_text'   => 'required|string',
            'choices_json'    => 'nullable|array',
            'choices_json.*'  => 'nullable|string',
            'answer_key_json' => 'nullable',
            'points'          => 'required|integer|min:1',
        ]);

        $choices = null;
        $answers = null;

        if ($validated['type'] === 'mcq') {
            // تنظيف جميع الخيارات من الفراغات وإزالة القيم الفارغة (كالـ null)
            $choices = collect($validated['choices_json'] ?? [])
                ->map(function ($c) {
                    // قد يكون $c null
                    return is_null($c) ? null : trim($c);
                })
                ->filter(function ($value) {
                    // القيمة غير فارغة تماما
                    return $value !== null && $value !== '';
                })
                ->values()
                ->toArray();

            if (count($choices) < 2) {
                return back()
                    ->withErrors(['choices_json' => 'يجب إدخال خيارين على الأقل'])
                    ->withInput();
            }

            // التأكد من وجود مؤشر الإجابة الصحيحة
            if (!array_key_exists('answer_key_json', $validated) || $validated['answer_key_json'] === null || $validated['answer_key_json'] === '') {
                return back()
                    ->withErrors(['answer_key_json' => 'يجب تحديد إجابة صحيحة واحدة على الأقل'])
                    ->withInput();
            }

            // المؤشر القادم غالباً ما يكون نص أو رقم (index)
            $answerIndex = $validated['answer_key_json'];

            // التأكد أن $answerIndex رقم صحيح وأنه يدل على خيار موجود (بعد التنظيف)
            if (!is_numeric($answerIndex) || !isset($choices[(int)$answerIndex])) {
                return back()
                    ->withErrors(['answer_key_json' => 'الإجابة المختارة غير صالحة'])
                    ->withInput();
            }

            $answers = [(int)$answerIndex];
        }

        if ($validated['type'] === 'text') {
            $answers = $validated['answer_key_json'] ?? null;
        }

        $question->update([
            'type'            => $validated['type'],
            'question_text'   => $validated['question_text'],
            'choices_json'    => $choices,
            'answer_key_json' => $answers,
            'points'          => $validated['points'],
        ]);

        return redirect()
            ->route('teacher.quiz_questions.index', $quiz_id)
            ->with('success', 'تم تحديث السؤال بنجاح');
    }
    

    public function destroy($quiz_id, $question_id)
    {
        // حذف سؤال
        $quiz = Quiz::findOrFail($quiz_id);
        $question = $quiz->questions()->findOrFail($question_id);

        $question->delete();

        return redirect()->route('teacher.quiz_questions.index', $quiz_id)
            ->with('success', 'تم حذف السؤال بنجاح');
    }

}
