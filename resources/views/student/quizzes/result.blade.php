@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(130deg, #f2f4fa 0%, #dbeafe 100%) !important;
        min-height: 100vh;
    }
    .result-wrapper {
        max-width: 1200px;
        margin: 40px auto 0;
        padding: 35px 28px 40px;
        background: linear-gradient(135deg, #fff 65%, #f1f5f9 100%);
        border-radius: 32px;
        box-shadow: 0px 8px 28px 0 rgba(30, 64, 175, 0.07),
                    0px 1.5px 6px 0 rgba(52,54,60,0.08);
        position: relative;
    }
    .result-header {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 25px;
        border-bottom: 2px solid #e0e7ff;
    }
    .result-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }
    .result-subtitle {
        font-size: 1.1rem;
        color: #64748b;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }
    .score-section {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }
    .score-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 20px;
        padding: 25px 35px;
        min-width: 250px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(71, 85, 105, 0.12);
        border: 2px solid #e2e8f0;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .score-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(71, 85, 105, 0.12);
    }
    .score-card.primary {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        border-color: #4f46e5;
        color: white;
        box-shadow: 0 6px 25px rgba(79, 70, 229, 0.25);
    }
    .score-card.primary .score-label {
        color: rgba(255, 255, 255, 0.85);
    }
    .score-card.success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border-color: #059669;
        color: white;
        box-shadow: 0 6px 25px rgba(5, 150, 105, 0.25);
    }
    .score-card.success .score-label {
        color: rgba(255, 255, 255, 0.85);
    }
    .score-card.warning {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        border-color: #d97706;
        color: white;
        box-shadow: 0 6px 25px rgba(217, 119, 6, 0.25);
    }
    .score-card.warning .score-label {
        color: rgba(255, 255, 255, 0.85);
    }
    .score-card.incorrect {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        border-color: #dc2626;
        color: white;
        box-shadow: 0 6px 25px rgba(220, 38, 38, 0.25);
    }
    .score-card.incorrect .score-label {
        color: rgba(255, 255, 255, 0.85);
    }
    .score-value {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 5px;
        line-height: 1;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .score-label {
        font-size: 1.1rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0;
        letter-spacing: 0.3px;
    }
    .score-percentage {
        font-size: 1.3rem;
        font-weight: 700;
        margin-top: 12px;
        opacity: 0.95;
        background: rgba(255, 255, 255, 0.15);
        display: inline-block;
        padding: 4px 16px;
        border-radius: 20px;
        backdrop-filter: blur(4px);
    }
    .questions-section {
        margin-top: 40px;
    }
    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 25px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e0e7ff;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .question-result-card {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 18px;
        padding: 0;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(71, 85, 105, 0.06);
        border: 1.5px solid #e0e7ff;
        overflow: hidden;
    }
    .question-result-header {
        background: linear-gradient(90deg, #f1f5f9 0%, #e0e7ff 100%);
        padding: 18px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #cbd5e1;
    }
    .question-result-header.correct {
        background: linear-gradient(90deg, #d1fae5 0%, #a7f3d0 100%);
        border-bottom-color: #10b981;
    }
    .question-result-header.incorrect {
        background: linear-gradient(90deg, #fee2e2 0%, #fecaca 100%);
        border-bottom-color: #ef4444;
    }
    .question-result-header.partial {
        background: linear-gradient(90deg, #fef3c7 0%, #fde68a 100%);
        border-bottom-color: #f59e0b;
    }
    .question-number {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e293b;
    }
    .question-points {
        font-size: 1.1rem;
        font-weight: 600;
        color: #475569;
    }
    .question-points .earned {
        color: #10b981;
        font-weight: 800;
    }
    .question-points .total {
        color: #64748b;
    }
    .question-result-body {
        padding: 25px;
    }
    .question-text {
        font-size: 1.25rem;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 20px;
        line-height: 1.6;
    }
    .answer-section {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
    }
    .answer-label {
        font-weight: 700;
        color: #475569;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .student-answer {
        font-size: 1.1rem;
        color: #1e293b;
        padding: 12px;
        background: #f8fafc;
        border-radius: 8px;
        border-right: 4px solid #818cf8;
        margin-bottom: 15px;
    }
    .student-answer.correct {
        border-right-color: #10b981;
        background: #f0fdf4;
    }
    .student-answer.incorrect {
        border-right-color: #ef4444;
        background: #fef2f2;
    }
    .student-answer.partial {
        border-right-color: #f59e0b;
        background: #fffbeb;
    }
    .correct-answer {
        font-size: 1.1rem;
        color: #1e293b;
        padding: 12px;
        background: #f0fdf4;
        border-radius: 8px;
        border-left: 4px solid #10b981;
    }
    .feedback-section {
        background: linear-gradient(90deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        padding: 18px;
        margin-top: 15px;
        border: 1px solid #e2e8f0;
    }
    .feedback-label {
        font-weight: 700;
        color: #475569;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .feedback-text {
        color: #334155;
        font-size: 1rem;
        line-height: 1.5;
    }
    .similarity-score {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        background: #dbeafe;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e40af;
        margin-top: 10px;
    }
    .actions-section {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 2px solid #e0e7ff;
    }
    .btn-return {
        background: linear-gradient(89deg, #475569 80%, #64748b 120%);
        color: white;
        border: none;
        padding: 14px 40px;
        font-size: 1.1rem;
        border-radius: 9999px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-return:hover {
        background: linear-gradient(89deg, #64748b 80%, #94a3b8 120%);
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(100, 116, 139, 0.3);
        color: white;
        text-decoration: none;
    }
    .btn-review {
        background: linear-gradient(89deg, #818cf8 80%, #a5b4fc 120%);
        color: white;
        border: none;
        padding: 14px 40px;
        font-size: 1.1rem;
        border-radius: 9999px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-review:hover {
        background: linear-gradient(89deg, #6366f1 80%, #818cf8 120%);
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(99, 102, 241, 0.3);
        color: white;
        text-decoration: none;
    }
    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: #64748b;
    }
    .empty-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }
    .empty-text {
        font-size: 1.2rem;
    }
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 700;
        margin-left: 15px;
    }
    .status-badge.completed {
        background: #d1fae5;
        color: #065f46;
    }
    .status-badge.time-ended {
        background: #fef3c7;
        color: #92400e;
    }
    .time-info {
        font-size: 1rem;
        color: #64748b;
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    @media (max-width: 768px) {
        .result-wrapper {
            padding: 25px 20px;
            margin: 20px 15px;
        }
        .result-title {
            font-size: 1.8rem;
            flex-direction: column;
            gap: 5px;
        }
        .score-section {
            flex-direction: column;
            align-items: center;
        }
        .score-card {
            width: 100%;
            max-width: 300px;
        }
        .question-result-header {
            flex-direction: column;
            gap: 10px;
            align-items: flex-start;
        }
        .actions-section {
            flex-direction: column;
            align-items: center;
        }
        .btn-return, .btn-review {
            width: 100%;
            max-width: 250px;
            justify-content: center;
        }
    }
</style>

<div class="result-wrapper">
    <div class="result-header">
        <h1 class="result-title">
            📊 نتائج الاختبار
            @if($attempt->is_submitted)
                <span class="status-badge completed">✅ تم الإرسال</span>
            @endif
            @if($attempt->time_ended)
                <span class="status-badge time-ended">⏰ انتهى الوقت</span>
            @endif
        </h1>
        <p class="result-subtitle">
            {{ $quiz->title }} - تم تقديم الإجابات في {{ $attempt->submitted_at->format('d/m/Y - h:i A') }}
        </p>
        
        @if($attempt->time_ended)
            <div class="time-info">
                ⏰ تم إنهاء الاختبار تلقائياً بعد انتهاء الوقت المحدد
            </div>
        @endif
    </div>

    <div class="score-section">
        <div class="score-card primary">
            <div class="score-value">{{ $attempt->score }}</div>
            <div class="score-label">النقاط المحصلة</div>
            <div class="score-percentage">
                {{ number_format(($attempt->score / max($maxScore, 1)) * 100, 1) }}%
            </div>
        </div>
        
        <div class="score-card success">
            <div class="score-value">{{ $maxScore }}</div>
            <div class="score-label">الدرجة الكاملة</div>
            <div class="score-percentage">100%</div>
        </div>
        
        @php
            $percentage = ($attempt->score / max($maxScore, 1)) * 100;
            $status = $percentage >= 80 ? 'success' : ($percentage >= 50 ? 'warning' : 'incorrect');
            $statusText = $percentage >= 80 ? 'ممتاز' : ($percentage >= 50 ? 'جيد' : 'يحتاج تحسين');
        @endphp
        
        <div class="score-card {{ $status }}">
            <div class="score-value">{{ $statusText }}</div>
            <div class="score-label">التقييم</div>
            <div class="score-percentage">
                @if($percentage >= 80)
                    🎉 رائع!
                @elseif($percentage >= 50)
                    👍 جيد جداً
                @else
                    💪 استمر في التعلم
                @endif
            </div>
        </div>
    </div>

    <div class="questions-section">
        <h2 class="section-title">📝 تفاصيل الأسئلة والإجابات</h2>
        
        @if($questions->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p class="empty-text">لا توجد أسئلة في هذا الاختبار</p>
            </div>
        @else
            @foreach($questions as $index => $question)
                @php
                    $answer = $attempt->answers->where('question_id', $question->id)->first();
                    $isCorrect = $answer ? $answer->is_correct : false;
                    $score = $answer ? $answer->score : 0;
                    $similarity = $answer ? $answer->similarity_score : null;
                    $feedback = $answer ? $answer->feedback : null;
                    
                    $headerClass = 'incorrect';
                    $answerClass = 'incorrect';
                    
                    if ($score == $question->points) {
                        $headerClass = 'correct';
                        $answerClass = 'correct';
                    } elseif ($score > 0 && $score < $question->points) {
                        $headerClass = 'partial';
                        $answerClass = 'partial';
                    }
                @endphp
                
                <div class="question-result-card">
                    <div class="question-result-header {{ $headerClass }}">
                        <div class="question-number">السؤال {{ $index + 1 }}</div>
                        <div class="question-points">
                            <span class="earned">{{ $score }}</span>
                            <span class="total">/ {{ $question->points }} نقطة</span>
                        </div>
                    </div>
                    
                    <div class="question-result-body">
                        <div class="question-text">{{ $question->question_text }}</div>
                        
                        <div class="answer-section">
                            @if($question->type === 'mcq')
                                <div class="answer-label">📌 إجابتك:</div>
                                <div class="student-answer {{ $answerClass }}">
                                    @if($answer && $answer->answer !== null)
                                        @php
                                            $options = is_array($question->choices_json) 
                                                ? $question->choices_json 
                                                : json_decode($question->choices_json, true);
                                            $studentChoiceIndex = $answer->answer;
                                            $studentAnswerText = $options[$studentChoiceIndex] ?? 'غير محدد';
                                        @endphp
                                        {{ $studentAnswerText }}
                                    @else
                                        لم تقم بالإجابة
                                    @endif
                                </div>
                                
                                @if($question->answer_key_json)
                                    @php
                                        $answerKey = is_array($question->answer_key_json)
                                            ? $question->answer_key_json
                                            : json_decode($question->answer_key_json, true);
                                        $correctIndex = $answerKey['correct'] ?? null;
                                        
                                        if ($correctIndex !== null) {
                                            $correctAnswerText = $options[$correctIndex] ?? 'غير محدد';
                                        }
                                    @endphp
                                    
                                    @if(isset($correctAnswerText))
                                        <div class="answer-label">✅ الإجابة الصحيحة:</div>
                                        <div class="correct-answer">{{ $correctAnswerText }}</div>
                                    @endif
                                @endif
                                
                            @elseif($question->type === 'text')
                                <div class="answer-label">📝 إجابتك:</div>
                                <div class="student-answer {{ $answerClass }}">
                                    {{ $answer && $answer->answer ? $answer->answer : 'لم تقم بالإجابة' }}
                                </div>
                                
                                @if($question->answer_key_json)
                                    @php
                                        $answerKey = is_array($question->answer_key_json)
                                            ? $question->answer_key_json
                                            : json_decode($question->answer_key_json, true);
                                        $modelAnswer = $answerKey['model_answer'] ?? '';
                                    @endphp
                                    
                                    @if($modelAnswer)
                                        <div class="answer-label">📘 النموذج الإرشادي:</div>
                                        <div class="correct-answer">{{ $modelAnswer }}</div>
                                    @endif
                                    
                                    @if($similarity !== null)
                                        <div class="similarity-score">
                                            🔍 نسبة التشابه: {{ number_format($similarity, 1) }}%
                                        </div>
                                    @endif
                                @endif
                            @endif
                        </div>
                        
                        @if($feedback)
                            <div class="feedback-section">
                                <div class="feedback-label">💬 التغذية الراجعة:</div>
                                <div class="feedback-text">{{ $feedback }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>
    
    <div class="actions-section">
        <a href="{{ route('dashboard') }}" class="btn-return">
            ← العودة للرئيسية
        </a>
 
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // إضافة تأثيرات تفاعلية بسيطة
    const questionCards = document.querySelectorAll('.question-result-card');
    
    questionCards.forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.99)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
        });
    });
    
    // إظهار/إخفاء تفاصيل الإجابة عند النقر (اختياري)
    questionCards.forEach(card => {
        const header = card.querySelector('.question-result-header');
        const body = card.querySelector('.question-result-body');
        
        header.addEventListener('click', function() {
            body.style.display = body.style.display === 'none' ? 'block' : 'none';
        });
    });
});
</script>
@endsection