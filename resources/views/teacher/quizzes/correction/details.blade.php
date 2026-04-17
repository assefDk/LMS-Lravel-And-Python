@extends('teacher.layouts.app')

@section('content')
<div class="rounded-2xl bg-gradient-to-br from-gray-900/90 to-gray-800/90 border border-gray-700/50 p-6 space-y-6 shadow-2xl">
    <!-- العنوان الرئيسي -->
    <div class="border-b border-gray-700/50 pb-4">
        <h2 class="text-2xl font-bold text-white">
            ✏️ تصحيح محاولة الاختبار
        </h2>
        <p class="text-sm text-gray-400 mt-1">تصحيح وتقييم إجابات الطالب</p>
    </div>

    <!-- معلومات المحاولة -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-gray-800/30 rounded-xl">
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                <span class="text-gray-400 text-sm">👤 اسم الطالب:</span>
                <span class="text-white font-medium">{{ $attempt->learner->name ?? 'غير معروف' }}</span>
            </div>
        </div>
        
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                <span class="text-gray-400 text-sm">📝 اسم الاختبار:</span>
                <span class="text-white font-medium">{{ $attempt->quiz->title ?? 'بدون اسم' }}</span>
            </div>
        </div>
        
        <div class="space-y-2">
            <div class="flex items-center gap-2">
                <span class="text-gray-400 text-sm">📅 تاريخ الإرسال:</span>
                <span class="text-white font-medium">
                    {{ $attempt->submitted_at ? \Carbon\Carbon::parse($attempt->submitted_at)->translatedFormat('Y/m/d - H:i') : '--' }}
                </span>
            </div>
        </div>
    </div>

    <!-- ملخص النتائج -->
    @php
        $totalScore = $answers->sum('score');
        $totalPoints = $answers->sum(function($answer) {
            return $answer->question->points ?? 0;
        });
        $percentage = $totalPoints > 0 ? round(($totalScore / $totalPoints) * 100, 1) : 0;
    @endphp
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-gradient-to-r from-blue-900/30 to-blue-800/20 p-4 rounded-xl border border-blue-700/30">
            <div class="text-center">
                <div class="text-sm text-gray-300">🎯 النقاط المحصلة</div>
                <div class="text-2xl font-bold text-white mt-1">{{ $totalScore }}/{{ $totalPoints }}</div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-emerald-900/30 to-emerald-800/20 p-4 rounded-xl border border-emerald-700/30">
            <div class="text-center">
                <div class="text-sm text-gray-300">📊 النسبة المئوية</div>
                <div class="text-2xl font-bold text-white mt-1">{{ $percentage }}%</div>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-purple-900/30 to-purple-800/20 p-4 rounded-xl border border-purple-700/30">
            <div class="text-center">
                <div class="text-sm text-gray-300">❓ عدد الأسئلة</div>
                <div class="text-2xl font-bold text-white mt-1">{{ $answers->count() }}</div>
            </div>
        </div>
    </div>

    <!-- نموذج التصحيح -->
    <form action="{{ route('teacher.quizzes.correction.submit', ['quizId' => $quizId, 'attemptId' => $attemptId]) }}" 
          method="POST" 
          id="correctionForm">
        @csrf
        @method('PUT')
        
        <!-- جدول الإجابات -->
        <div class="bg-gray-900/40 rounded-xl border border-gray-700/50 overflow-hidden">
            @if($answers->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-800/70">
                            <tr>
                                <th class="py-3 px-4 text-right text-xs font-semibold text-gray-300 uppercase tracking-wider border-b border-gray-700/50">
                                    #
                                </th>
                                <th class="py-3 px-4 text-right text-xs font-semibold text-gray-300 uppercase tracking-wider border-b border-gray-700/50 w-1/4">
                                    السؤال
                                </th>
                                <th class="py-3 px-4 text-right text-xs font-semibold text-gray-300 uppercase tracking-wider border-b border-gray-700/50 w-1/4">
                                    إجابة الطالب
                                </th>
                                <th class="py-3 px-4 text-right text-xs font-semibold text-gray-300 uppercase tracking-wider border-b border-gray-700/50">
                                    الحالة
                                </th>
                                <th class="py-3 px-4 text-right text-xs font-semibold text-gray-300 uppercase tracking-wider border-b border-gray-700/50" style="width: 200px;">
                                    التصحيح
                                </th>
                                @if($answers->contains(fn($a) => $a->question->type !== 'mcq'))
                                    <th class="py-3 px-4 text-right text-xs font-semibold text-gray-300 uppercase tracking-wider border-b border-gray-700/50" style="width: 250px;">
                                        Feedback
                                    </th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/50">
                            @foreach($answers as $answer)
                                @php
                                    $question = $answer->question;
                                    $isMcq = $question->type === 'mcq';
                                    
                                    // معالجة choices_json
                                    $choices = [];
                                    if (isset($question->choices_json)) {
                                        if (is_string($question->choices_json)) {
                                            $choices = json_decode($question->choices_json, true) ?? [];
                                        } elseif (is_array($question->choices_json)) {
                                            $choices = $question->choices_json;
                                        }
                                    }
                                    
                                    // معالجة answer_key_json
                                    $correctAnswers = [];
                                    if (isset($question->answer_key_json)) {
                                        if (is_string($question->answer_key_json)) {
                                            $correctAnswers = json_decode($question->answer_key_json, true) ?? [];
                                        } elseif (is_array($question->answer_key_json)) {
                                            $correctAnswers = $question->answer_key_json;
                                        }
                                    }
                                    
                                    // تحديد إذا كانت إجابة MCQ صحيحة تلقائياً
                                    $isCorrectMcq = false;
                                    $correctAnswerText = '';
                                    if ($isMcq && !empty($choices) && !empty($correctAnswers)) {
                                        $studentAnswer = $answer->answer;
                                        
                                        if (is_numeric($studentAnswer)) {
                                            $studentAnswer = (int)$studentAnswer;
                                        }
                                        
                                        $correctAnswerIndex = $correctAnswers[0] ?? null;
                                        $correctAnswerText = $choices[$correctAnswerIndex] ?? null;
                                        
                                        $isCorrectMcq = (
                                            ($studentAnswer === $correctAnswerIndex) ||
                                            ($studentAnswer === $correctAnswerText) ||
                                            (is_string($studentAnswer) && $studentAnswer == $correctAnswerText)
                                        );
                                    }
                                    
                                    $defaultScore = $isMcq ? ($isCorrectMcq ? ($question->points ?? 1) : 0) : $answer->score;
                                @endphp
                                
                                <tr class="hover:bg-gray-800/30 transition-colors">
                                    <!-- رقم السؤال -->
                                    <td class="py-4 px-4 text-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-800 text-gray-300 font-medium">
                                            {{ $loop->iteration }}
                                        </span>
                                    </td>
                                    
                                    <!-- نص السؤال -->
                                    <td class="py-4 px-4">
                                        <div class="text-white font-medium text-sm">
                                            {{ $question->question_text ?? '-' }}
                                        </div>
                                        @if($isMcq && !empty($choices))
                                            <div class="mt-2 text-xs text-gray-400">
                                                <span class="font-medium">الاختيارات:</span>
                                                <div class="flex flex-wrap gap-1 mt-1">
                                                    @foreach($choices as $index => $choice)
                                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded bg-gray-800/50 text-gray-300 text-xs">
                                                            {{ $choice }}
                                                            @if(in_array($index, $correctAnswers))
                                                                <span class="text-emerald-400">✓</span>
                                                            @endif
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                        <input type="hidden" name="answers[{{ $answer->id }}][question_id]" value="{{ $question->id }}">
                                        <input type="hidden" name="answers[{{ $answer->id }}][type]" value="{{ $question->type }}">
                                        <input type="hidden" name="answers[{{ $answer->id }}][max_points]" value="{{ $question->points ?? 1 }}">
                                    </td>
                                    
                                    <!-- إجابة الطالب -->
                                    <td class="py-4 px-4">
                                        @if($isMcq && !empty($choices))
                                            @php
                                                $studentAnswerText = $answer->answer;
                                                if (is_numeric($answer->answer) && isset($choices[$answer->answer])) {
                                                    $studentAnswerText = $choices[$answer->answer];
                                                }
                                            @endphp
                                            <div class="text-white font-medium text-sm">{{ $studentAnswerText }}</div>
                                            
                                        @else
                                            <div class="text-white whitespace-pre-wrap text-sm">{{ $answer->answer }}</div>
                                        @endif
                                    </td>
                                    
                                    <!-- الحالة التلقائية -->
                                    <td class="py-4 px-4 text-center">
                                        @if($isMcq)
                                            @if($isCorrectMcq)
                                                <span class="inline-flex items-center justify-center gap-1 px-3 py-1 rounded-full bg-emerald-900/30 text-emerald-400 text-xs font-medium border border-emerald-700/50 w-full">
                                                    <svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                    صحيحة
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center gap-1 px-3 py-1 rounded-full bg-rose-900/30 text-rose-400 text-xs font-medium border border-rose-700/50 w-full">
                                                    <svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                    </svg>
                                                    خاطئة
                                                </span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center justify-center gap-1 px-3 py-1 rounded-full bg-amber-900/30 text-amber-400 text-xs font-medium border border-amber-700/50 w-full">
                                                📝 تقييم يدوي
                                            </span>
                                        @endif
                                    </td>
                                    
                                    <!-- التصحيح - مقسم حسب نوع السؤال -->
                                    <td class="py-4 px-4">
                                        <div class="flex flex-col items-center justify-center h-full space-y-2">
                                            @if($isMcq)
                                                <!-- MCQ - أزرار صغيرة في وسط الخلية -->
                                                <div class="flex items-center justify-center gap-2">
                                                    <label class="inline-flex items-center cursor-pointer">
                                                        <input type="radio" 
                                                               name="answers[{{ $answer->id }}][is_correct]" 
                                                               value="1"
                                                               class="hidden peer"
                                                               onchange="updateMcqScore({{ $answer->id }}, true)"
                                                               {{ $isCorrectMcq ? 'checked' : '' }}>
                                                        <span class="inline-flex items-center justify-center gap-1 px-2 py-1 rounded-full border peer-checked:bg-emerald-900/30 peer-checked:text-emerald-400 peer-checked:border-emerald-700/50 bg-gray-800/50 text-gray-300 border-gray-700 transition-all text-xs w-16">
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                            </svg>
                                                            صح
                                                        </span>
                                                    </label>
                                                    
                                                    <label class="inline-flex items-center cursor-pointer">
                                                        <input type="radio" 
                                                               name="answers[{{ $answer->id }}][is_correct]" 
                                                               value="0"
                                                               class="hidden peer"
                                                               onchange="updateMcqScore({{ $answer->id }}, false)"
                                                               {{ !$isCorrectMcq ? 'checked' : '' }}>
                                                        <span class="inline-flex items-center justify-center gap-1 px-2 py-1 rounded-full border peer-checked:bg-rose-900/30 peer-checked:text-rose-400 peer-checked:border-rose-700/50 bg-gray-800/50 text-gray-300 border-gray-700 transition-all text-xs w-16">
                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                            </svg>
                                                            خطأ
                                                        </span>
                                                    </label>
                                                </div>
                                                
                                                <input type="hidden" 
                                                       name="answers[{{ $answer->id }}][score]" 
                                                       id="score_{{ $answer->id }}" 
                                                       value="{{ $defaultScore }}">
                                                
                                                <!-- عرض النقاط بشكل مصغر -->
                                                <div class="text-center">
                                                    <div class="flex items-center justify-center gap-1">
                                                        <span id="score_display_{{ $answer->id }}" 
                                                              class="text-base font-bold {{ $isCorrectMcq ? 'text-emerald-400' : 'text-rose-400' }}">
                                                            {{ $defaultScore }}
                                                        </span>
                                                        <span class="text-xs text-gray-500">/{{ $question->points ?? 1 }}</span>
                                                    </div>
                                                </div>
                                                
                                            @else
                                                <!-- الإجابات النصية - تصميم مضغوط -->
                                                <div class="w-full space-y-1">
                                                    <div class="relative">
                                                        <input type="number" 
                                                               name="answers[{{ $answer->id }}][score]" 
                                                               value="{{ $answer->score }}"
                                                               min="0" 
                                                               max="{{ $question->points ?? 1 }}" 
                                                               step="0.5"
                                                               class="w-full px-2 py-1.5 bg-gray-800/50 border border-gray-700 rounded-lg text-white text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition text-center"
                                                               onchange="updateTotalScore()"
                                                               placeholder="النقاط">
                                                        <div class="absolute -bottom-5 left-0 right-0 text-center">
                                                            <span class="text-xs text-gray-500">حد أقصى: {{ $question->points ?? 1 }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <!-- Feedback - يظهر فقط للإجابات النصية -->
                                    @if(!$isMcq)
                                        <td class="py-4 px-4">
                                            <textarea name="answers[{{ $answer->id }}][feedback]"
                                                      rows="1"
                                                      class="w-full px-2 py-1.5 bg-gray-800/50 border border-gray-700 rounded-lg text-white text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition resize-none"
                                                      placeholder="اكتب ملاحظاتك هنا..."
                                                      oninput="autoResize(this)">{{ old('answers.' . $answer->id . '.feedback', $answer->feedback) }}</textarea>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-gray-400 text-lg mb-2">📭 لا توجد إجابات متاحة للتصحيح</div>
                    <p class="text-gray-500 text-sm">لم يقم الطالب بالإجابة على أي سؤال بعد</p>
                </div>
            @endif
        </div>

        <!-- أزرار التصحيح -->
        <div class="flex flex-wrap gap-3 justify-between items-center pt-4 border-t border-gray-700/50">
            <div class="flex gap-2">
                <a href="{{ route('teacher.quizzes.correction') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm font-medium transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    رجوع
                </a>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <div class="text-sm text-gray-400">النتيجة الحالية:</div>
                    <div class="text-lg font-bold text-white">
                        <span id="current_total">{{ $totalScore }}</span>/<span id="max_total">{{ $totalPoints }}</span>
                        (<span id="current_percentage">{{ $percentage }}</span>%)
                    </div>
                </div>
                
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gradient-to-r from-blue-600 to-emerald-600 hover:from-blue-700 hover:to-emerald-700 text-white font-medium transition-all duration-200 shadow-lg">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    حفظ التصحيح
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    // دالة لتحديث نقاط MCQ عند تغيير الحالة
    function updateMcqScore(answerId, isCorrect) {
        const maxPoints = document.querySelector(`input[name="answers[${answerId}][max_points]"]`).value;
        const scoreInput = document.getElementById(`score_${answerId}`);
        const scoreDisplay = document.getElementById(`score_display_${answerId}`);
        
        const score = isCorrect ? parseFloat(maxPoints) : 0;
        
        scoreInput.value = score;
        scoreDisplay.textContent = score;
        
        if (isCorrect) {
            scoreDisplay.className = 'text-base font-bold text-emerald-400';
        } else {
            scoreDisplay.className = 'text-base font-bold text-rose-400';
        }
        
        updateTotalScore();
    }
    
    // دالة لحساب المجموع الكلي
    function updateTotalScore() {
        let totalScore = 0;
        let totalMax = 0;
        
        // جمع نقاط MCQ
        document.querySelectorAll('input[id^="score_"]').forEach(input => {
            totalScore += parseFloat(input.value) || 0;
        });
        
        // جمع نقاط الإجابات النصية
        document.querySelectorAll('input[name*="[score]"]').forEach(input => {
            if (!input.id.startsWith('score_')) {
                totalScore += parseFloat(input.value) || 0;
            }
        });
        
        // جمع النقاط القصوى
        document.querySelectorAll('input[name*="[max_points]"]').forEach(input => {
            totalMax += parseFloat(input.value) || 0;
        });
        
        // حساب النسبة
        const percentage = totalMax > 0 ? ((totalScore / totalMax) * 100).toFixed(1) : 0;
        
        // تحديث العرض
        document.getElementById('current_total').textContent = totalScore;
        document.getElementById('max_total').textContent = totalMax;
        document.getElementById('current_percentage').textContent = percentage;
    }
    
    // دالة لتعديل حجم textarea تلقائياً
    function autoResize(textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = (textarea.scrollHeight) + 'px';
    }
    
    // تطبيق autoResize على جميع textareas عند التحميل
    document.addEventListener('DOMContentLoaded', function() {
        updateTotalScore();
        
        // ضبط حجم textareas الموجودة
        document.querySelectorAll('textarea').forEach(textarea => {
            autoResize(textarea);
        });
    });
</script>

<style>
    /* تحسينات للتصميم المصغر */
    input[type="radio"]:checked + span {
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
        transform: scale(0.98);
    }
    
    /* تحسين عرض الأزرار */
    label span {
        transition: all 0.2s ease;
    }
    
    label span:hover {
        transform: translateY(-1px);
    }
    
    /* تحسين عرض الجدول */
    table th, table td {
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    
    /* جعل الخلايا أكثر انضغاطاً */
    .min-w-full {
        min-width: 900px;
    }
    
    /* تحسين عرض الأزرار في وسط الخلية */
    .flex-center {
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endsection