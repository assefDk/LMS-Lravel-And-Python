@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(130deg, #f2f4fa 0%, #dbeafe 100%) !important;
        min-height: 100vh;
    }
    .quiz-wrapper {
        max-width: 1200px;
        margin: 40px auto 0;
        padding: 35px 28px 24px;
        background: linear-gradient(135deg, #fff 65%, #f1f5f9 100%);
        border-radius: 32px;
        box-shadow: 0px 8px 28px 0 rgba(30, 64, 175, 0.07),
                    0px 1.5px 6px 0 rgba(52,54,60,0.08);
        position: relative;
    }
    .quiz-header {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-bottom: 28px;
        flex-wrap: wrap;
        position: relative;
    }
    .quiz-header .quiz-title-group {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
    }
    .quiz-header .quiz-badge {
        font-size: 1.1rem;
        background: #e0e7ff;
        color: #334155;
        padding: 6px 17px 6px 10px;
        border-radius: 20px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .quiz-header .quiz-badge svg {
        filter: brightness(0) invert(0.4) drop-shadow(0px 0px 1px #a5b4fc70);
    }
    /* Timer Styling - NEW */
    .timer-container {
        display: flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        padding: 8px 16px;
        border-radius: 20px;
        border: 2px solid #fbbf24;
        box-shadow: 0 2px 8px rgba(251, 191, 36, 0.2);
    }
    .timer-icon {
        font-size: 1.2rem;
    }
    .timer-text {
        font-size: 1.05rem;
        font-weight: 700;
        color: #92400e;
        direction: ltr;
        text-align: center;
        min-width: 80px;
    }
    .timer-warning {
        background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
        border-color: #ef4444;
        animation: pulse 1s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }
    .quiz-header .btn-submit-top {
        margin-right: 18px;
        background: linear-gradient(89deg,#22d3ee 80%,#38bdf8 120%);
        color: #043348;
        font-size: 1.05rem;
        font-weight: 700;
        padding: 10px 30px;
        border-radius: 9999px;
        border: none;
        transition: background .16s, box-shadow .18s;
        box-shadow: 0 2px 8px 0 rgba(71, 85, 105, .11);
        display: inline-block;
    }
    .quiz-header .btn-submit-top:disabled {
        background: #e5e7eb !important;
        color: #a1a1aa;
        cursor: not-allowed;
    }
    .quiz-header .btn-submit-top:hover:not(:disabled) {
        background: linear-gradient(89deg,#818cf8 80%,#a5b4fc 140%);
        color: #fff;
        box-shadow: 0 3px 16px 0 #a5b4fc30;
    }
    .quiz-main {
        display: flex;
        flex-direction: row-reverse;
        gap: 48px;
    }
    @media (max-width: 991px) {
        .quiz-main {
            flex-direction: column;
            gap: 0;
        }
        .sidebar-questions {
            width: 100%;
            margin-bottom: 28px;
        }
        .questions-area {
            width: 100%;
        }
        .quiz-header {
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
        }
        .quiz-header .btn-submit-top {
            margin-right: 0;
        }
        .timer-container {
            order: 2;
            justify-content: center;
        }
    }
    .sidebar-questions {
        flex: 0 0 265px;
        margin-bottom: 0;
        background: linear-gradient(120deg, #f8fafc 80%, #e0e7ff 100%);
        border-radius: 18px;
        padding: 24px 14px 22px 14px;
        box-shadow: 0 2px 12px rgba(71, 85, 105, .09);
        margin-right: 0;
        margin-left: 35px;
        border: 1px solid #e0e7ff;
    }
    @media (max-width: 991px) {
        .sidebar-questions {
            margin-left: 0;
        }
    }
    .sidebar-questions h5 {
        font-weight: 800;
        margin-bottom: 23px;
        text-align: center;
        color: #334155;
        letter-spacing: .1px;
        font-size: 1.2rem;
    }
    .question-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .question-list li {
        padding: 11px 0;
        background: linear-gradient(90deg, #e0e7ff 65%, #f1f5f9 100%);
        border-radius: 14px;
        cursor: pointer;
        font-weight: 650;
        font-size: 1.0rem;
        transition: box-shadow 0.17s, color 0.15s, background 0.15s, border 0.2s;
        border: 2px solid transparent;
        text-align: center;
        color: #4b5563;
        position: relative;
        letter-spacing: -.1px;
    }
    .question-list li.active, .question-list li:focus {
        border-color: #6366f1;
        background: linear-gradient(90deg, #818cf8 40%, #a5b4fc 100%);
        color: #fff;
        box-shadow: 0 2px 9px #818cf820;
    }
    .question-list li.done:not(.active) {
        border-color: #22c55e !important;
        background: linear-gradient(90deg, #bbf7d0 0%, #22d3ee 120%);
        color: #226043;
    }
    .question-list li:hover:not(.active):not(.done) {
        background: linear-gradient(90deg, #dbeafe 0%, #a5b4fc 100%);
        color: #111827;
    }
    .questions-area {
        flex: 1 1 auto;
        min-width: 0;
        width: 670px;
        max-width: 700px;
    }
    @media (max-width: 991px) {
        .questions-area {
            width: 100%;
            max-width: 100%;
        }
    }
    .question-view-card {
        border-radius: 20px;
        box-shadow: 0 4px 16px 0 #cbd5e1aa;
        background: linear-gradient(135deg, #f8fafc 55%, #f1f5f9 100%);
        margin-bottom: 15px;
        border: 1.3px solid #e0e7ff;
        position: relative;
        overflow: hidden;
        transition: box-shadow 0.23s;
        display: none;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }
    .question-view-card.active {
        display: block;
        animation: popIn 0.4s;
    }
    @keyframes popIn {
        0% { opacity: 0; transform: translateY(32px) scale(.97);}
        60% { opacity: 1;}
        100% { opacity: 1; transform: translateY(0) scale(1);}
    }
    .question-header {
        background: linear-gradient(87deg,#818cf8 70%,#dbeafe 100%);
        color: #373d53;
        font-size: 1.18rem;
        letter-spacing: .3px;
        font-weight: bold;
        text-align: right;
        padding: 16px 28px;
        border-bottom: 1px solid #a5b4fc;
        direction: rtl;
    }
    .question-body {
        padding: 34px 32px;
    }
    .question-text {
        font-size: 1.23rem;
        font-weight: 600;
        color: #0f172a;
        text-align: right;
        margin-bottom: 22px;
        line-height: 1.7;
        letter-spacing: -.05px;
    }
    .form-check {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 1rem;
    }
    .form-check-input[type="radio"] {
        accent-color: #818cf8;
        transition: box-shadow .16s;
        width: 20px;
        height: 20px;
        margin-top: 2.5px;
        border-radius: 50%;
        outline: none;
        background: #e0e7ff;
    }
    .form-check-input:focus {
        box-shadow: 0 0 0 2px #a5b4fc80;
    }
    .form-check-label {
        font-size: 1.03rem;
        color: #1e293b;
        font-weight: 500;
        padding-top: 1px;
        user-select: text;
        cursor: pointer;
    }
    .answer-textarea {
        min-height: 96px;
        width: 100%;
        border-radius: 14px;
        border: 1.5px solid #a5b4fc;
        padding: 13px 14px;
        font-size: 1.1rem;
        background: #f8fafc;
        color: #1e293b;
        transition: border .14s, background .14s;
        resize: vertical;
        outline: none;
    }
    .answer-textarea:focus {
        border-color: #6366f1;
        background: #e0e7ff;
        color: #2d3c56;
    }
    .navigation-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 36px;
        background: none;
        padding: 0 4px;
    }
    .navigation-buttons .btn {
        padding: 12px 38px;
        font-size: 1.12rem;
        border-radius: 9999px;
        border: none;
        font-weight: 700;
        transition: background .16s, box-shadow .18s;
        box-shadow: 0 2px 8px 0 rgba(71, 85, 105, .11);
    }
    .navigation-buttons .btn:disabled {
        background: #e5e7eb !important;
        color: #a1a1aa;
        cursor: not-allowed;
    }
    .navigation-buttons .btn-primary {
        background: linear-gradient(89deg,#a5b4fc 80%,#818cf8 120%);
        color: #373d53;
    }
    .navigation-buttons .btn-primary:hover:not(:disabled) {
        background: linear-gradient(89deg,#6366f1 90%,#a5b4fc 120%);
        color: #fff;
        box-shadow: 0 3px 10px 0 #6366f110;
    }
    .navigation-buttons .btn-secondary {
        background: #f8fafc;
        color: #64748b;
        border: 1.2px solid #cbd5e1;
    }
    .navigation-buttons .btn-secondary:hover:not(:disabled) {
        background: #e0e7ff;
        color: #373d53;
    }
    .navigation-buttons .btn-submit {
        background: linear-gradient(89deg,#22d3ee 80%,#38bdf8 120%);
        color: #043348;
        font-size: 1.18rem;
    }
    .navigation-buttons .btn-submit:hover:not(:disabled) {
        background: linear-gradient(89deg,#818cf8 80%,#a5b4fc 140%);
        color: #fff;
        box-shadow: 0 3px 16px 0 #a5b4fc30;
    }
    .step-indicator {
        text-align: center;
        padding-top: 20px;
        color: #64748b;
        font-size: .98rem;
        letter-spacing: .2px;
        opacity: .92;
        font-weight: 600;
    }
    /* Scrollbar Styling */
    .sidebar-questions ul {
        max-height: 66vh;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #a5b4fc #e0e7ff;
    }
    .sidebar-questions ul::-webkit-scrollbar {
        width: 7px;
        background: #e0e7ff;
        border-radius: 5px;
    }
    .sidebar-questions ul::-webkit-scrollbar-thumb {
        background: #a5b4fc;
        border-radius: 10px;
    }
    /* Time End Modal - NEW */
    .time-end-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        animation: fadeIn 0.3s;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .time-end-content {
        background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
        padding: 40px;
        border-radius: 24px;
        text-align: center;
        max-width: 450px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.4s;
    }
    @keyframes slideUp {
        from { transform: translateY(40px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .time-end-icon {
        font-size: 4rem;
        color: #ef4444;
        margin-bottom: 20px;
    }
    .time-end-title {
        font-size: 1.8rem;
        color: #dc2626;
        margin-bottom: 15px;
        font-weight: 700;
    }
    .time-end-message {
        font-size: 1.1rem;
        color: #4b5563;
        margin-bottom: 30px;
        line-height: 1.6;
    }
    .time-end-button {
        background: linear-gradient(89deg,#ef4444 80%,#dc2626 120%);
        color: white;
        border: none;
        padding: 12px 40px;
        font-size: 1.1rem;
        border-radius: 9999px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }
    .time-end-button:hover {
        background: linear-gradient(89deg,#dc2626 80%,#b91c1c 120%);
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(220, 38, 38, 0.3);
    }
    /* Confirm Submit Modal - NEW */
    .confirm-submit-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9998;
        justify-content: center;
        align-items: center;
        animation: fadeIn 0.3s;
    }
    .confirm-submit-content {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        padding: 40px;
        border-radius: 24px;
        text-align: center;
        max-width: 450px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        animation: slideUp 0.4s;
        border: 1px solid #334155;
    }
    .confirm-submit-icon {
        font-size: 4rem;
        color: #fbbf24;
        margin-bottom: 20px;
    }
    .confirm-submit-title {
        font-size: 1.8rem;
        color: #fff;
        margin-bottom: 15px;
        font-weight: 700;
    }
    .confirm-submit-message {
        font-size: 1.1rem;
        color: #cbd5e1;
        margin-bottom: 30px;
        line-height: 1.6;
    }
    .confirm-submit-actions {
        display: flex;
        justify-content: center;
        gap: 15px;
    }
    .confirm-submit-cancel {
        background: linear-gradient(89deg,#475569 80%,#64748b 120%);
        color: white;
        border: none;
        padding: 12px 30px;
        font-size: 1.1rem;
        border-radius: 9999px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    .confirm-submit-cancel:hover {
        background: linear-gradient(89deg,#64748b 80%,#94a3b8 120%);
        transform: translateY(-2px);
    }
    .confirm-submit-confirm {
        background: linear-gradient(89deg,#22d3ee 80%,#38bdf8 120%);
        color: #043348;
        border: none;
        padding: 12px 30px;
        font-size: 1.1rem;
        border-radius: 9999px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }
    .confirm-submit-confirm:hover {
        background: linear-gradient(89deg,#38bdf8 80%,#60a5fa 120%);
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(56, 189, 248, 0.3);
    }
</style>

<!-- Time End Modal -->
<div id="timeEndModal" class="time-end-modal">
    <div class="time-end-content">
        <div class="time-end-icon">⏰</div>
        <h2 class="time-end-title">انتهى وقت الاختبار!</h2>
        <p class="time-end-message">
            لقد انتهى الوقت المخصص لهذا الاختبار. سيتم إرسال إجاباتك تلقائياً.
        </p>
        <button id="timeEndBtn" class="time-end-button">موافق</button>
    </div>
</div>

<!-- Confirm Submit Modal - NEW -->
<div id="confirmSubmitModal" class="confirm-submit-modal">
    <div class="confirm-submit-content">
        <div class="confirm-submit-icon">⚠️</div>
        <h2 class="confirm-submit-title">تأكيد إنهاء الاختبار</h2>
        <p class="confirm-submit-message">
            هل أنت متأكد من إنهاء الاختبار؟
            <br>
            <span style="color: #fbbf24; font-weight: 600;">
                بمجرد إنهاء الاختبار، لا يمكنك العودة لتعديل الإجابات.
            </span>
            <br><br>
            <span id="unansweredCount" style="color: #ef4444; font-weight: 600;"></span>
        </p>
        <div class="confirm-submit-actions">
            <button id="cancelSubmitBtn" class="confirm-submit-cancel">
                إلغاء والعودة
            </button>
            <button id="confirmSubmitBtn" class="confirm-submit-confirm">
                نعم، أنهِ الاختبار
            </button>
        </div>
    </div>
</div>

<div class="quiz-wrapper">
    <form id="questionForm" method="POST"
        action="{{ 
            $quiz->auto_grading 
                ? route('quizzes.submitAi', [$quiz->id, $attempt->id]) 
                : route('quizzes.submit', [$quiz->id, $attempt->id]) 
            }}">        
        @csrf
        <!-- Hidden field to track time ended -->
        <input type="hidden" name="time_ended" id="timeEnded" value="0">

        <div class="quiz-header">
            <div class="quiz-title-group">
                <span class="quiz-badge">
                    {{ $quiz->title }}
                </span>
                <!-- Timer Display -->
                @if($quiz->time_limit)
                    <div class="timer-container" id="timerContainer">
                        <span class="timer-icon">⏱️</span>
                        <span class="timer-text" id="timerDisplay">00:00</span>
                    </div>
                @endif
            </div>
            <button type="button" id="submitBtnTop" class="btn btn-submit-top">
                إنهاء الاختبار
            </button>
        </div>

        <div class="quiz-main">
            {{-- Sidebar (يمين) --}}
            <div class="sidebar-questions">
                <h5>الأسئلة</h5>
                <ul class="question-list">
                    @foreach($questions as $index => $question)
                        <li data-index="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}">
                            السؤال {{ $index + 1 }}
                            <span class="ms-1"></span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- المحتوى الأساسي (يسار) --}}
            <div class="questions-area">
                @foreach($questions as $index => $question)
                    <div class="question-view-card{{ $index === 0 ? ' active' : '' }}">
                        <div class="question-header">
                            سؤال {{ $index + 1 }}
                        </div>
                        <div class="question-body">
                            <div class="question-text">
                                {{ $question->question_text }}
                            </div>

                            @if($question->type === 'mcq' && $question->choices_json)
                                @php
                                    $options = is_array($question->choices_json)
                                        ? $question->choices_json
                                        : json_decode($question->choices_json, true);
                                @endphp

                                @foreach($options as $i => $option)
                                    <div class="form-check">
                                        <input class="form-check-input"
                                            type="radio"
                                            name="answers[{{ $question->id }}]"
                                            id="answer-{{ $question->id }}-{{$i}}"
                                            value="{{ $i }}">
                                        <label class="form-check-label" for="answer-{{ $question->id }}-{{$i}}">
                                            {{ $option }}
                                        </label>
                                    </div>
                                @endforeach
                            @else
                                <textarea class="answer-textarea"
                                    name="answers[{{ $question->id }}]"
                                    placeholder="✍️ اكتب إجابتك هنا..."></textarea>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="navigation-buttons">
                    <button type="button" id="prevBtn" class="btn btn-secondary" disabled>
                        السابق
                    </button>
                    <div class="step-indicator">
                        <span id="stepInfo">{{ count($questions) ? '1' : '0' }} / {{ count($questions) }}</span>
                    </div>
                    <button type="button" id="nextBtn" class="btn btn-primary">
                        التالي
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.question-view-card');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtnTop = document.getElementById('submitBtnTop');
    const sidebarItems = document.querySelectorAll('.question-list li');
    const stepInfo = document.getElementById('stepInfo');
    const total = cards.length;
    
    // Timer Variables
    const timeLimitMinutes = {{ $quiz->time_limit ?? 0 }};
    const timerDisplay = document.getElementById('timerDisplay');
    const timerContainer = document.getElementById('timerContainer');
    const timeEndedField = document.getElementById('timeEnded');
    const timeEndModal = document.getElementById('timeEndModal');
    const timeEndBtn = document.getElementById('timeEndBtn');
    
    // Confirm Submit Modal Variables - NEW
    const confirmSubmitModal = document.getElementById('confirmSubmitModal');
    const cancelSubmitBtn = document.getElementById('cancelSubmitBtn');
    const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');
    const unansweredCountElement = document.getElementById('unansweredCount');
    
    let currentIndex = 0;
    let timerInterval = null;
    let timeLeftSeconds = timeLimitMinutes * 60; // تحويل الدقائق لثواني
    let isTimeUp = false;
    let userConfirmedSubmit = false; // متغير جديد لتتبع إذا المستخدم أكد الإرسال

    // Timer Function
    function startTimer() {
        if (timeLimitMinutes <= 0 || isTimeUp) return;
        
        updateTimerDisplay();
        
        timerInterval = setInterval(() => {
            timeLeftSeconds--;
            
            if (timeLeftSeconds <= 0) {
                clearInterval(timerInterval);
                timeLeftSeconds = 0;
                isTimeUp = true;
                handleTimeUp();
            } else if (timeLeftSeconds <= 60) {
                // آخر دقيقة: تغيير اللون للتحذير
                timerContainer.classList.add('timer-warning');
            }
            
            updateTimerDisplay();
        }, 1000);
    }
    
    function updateTimerDisplay() {
        if (!timerDisplay) return;
        
        const minutes = Math.floor(timeLeftSeconds / 60);
        const seconds = timeLeftSeconds % 60;
        timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        // تحديث عنوان الصفحة أيضًا للرؤية خارج التبويب
        document.title = `(${minutes}:${seconds.toString().padStart(2, '0')}) ${document.title.split(')').pop() || 'الاختبار'}`;
    }
    
    function handleTimeUp() {
        // إظهار المودال
        timeEndModal.style.display = 'flex';
        
        // تعطيل جميع المدخلات
        document.querySelectorAll('input, textarea, button').forEach(el => {
            if (el.id !== 'timeEndBtn') el.disabled = true;
        });
        
        // تعيين الحقل المخفي
        timeEndedField.value = '1';
        
        // إرسال النموذج بعد 3 ثواني تلقائياً
        setTimeout(() => {
            if (!document.querySelector('#questionForm').checkValidity()) {
                document.querySelector('#questionForm').reportValidity();
            }
            document.getElementById('questionForm').submit();
        }, 3000);
    }
    
    // Time End Button Handler
    timeEndBtn.addEventListener('click', function() {
        timeEndModal.style.display = 'none';
        document.getElementById('questionForm').submit();
    });

    // Calculate unanswered questions - NEW
    function countUnansweredQuestions() {
        let unanswered = 0;
        cards.forEach((card) => {
            let answered = false;
            if (card.querySelector('.form-check-input[type="radio"]')) {
                let radios = card.querySelectorAll('.form-check-input[type="radio"]');
                radios.forEach(r => { if (r.checked) answered = true; });
            } else {
                let textarea = card.querySelector('.answer-textarea');
                if (textarea && textarea.value.trim().length > 0) answered = true;
            }
            if (!answered) unanswered++;
        });
        return unanswered;
    }

    // Update unanswered count in modal - NEW
    function updateUnansweredCount() {
        const unanswered = countUnansweredQuestions();
        if (unanswered > 0) {
            unansweredCountElement.textContent = `لديك ${unanswered} سؤال لم يتم الإجابة عليه.`;
        } else {
            unansweredCountElement.textContent = 'لقد أجبت على جميع الأسئلة.';
        }
    }

    // Show confirm submit modal - NEW
    submitBtnTop.addEventListener('click', function() {
        updateUnansweredCount();
        confirmSubmitModal.style.display = 'flex';
    });

    // Cancel submit - NEW
    cancelSubmitBtn.addEventListener('click', function() {
        confirmSubmitModal.style.display = 'none';
    });

    // Confirm submit - NEW
    confirmSubmitBtn.addEventListener('click', function() {
        userConfirmedSubmit = true; // وضعنا العلم هنا
        confirmSubmitModal.style.display = 'none';
        
        // إيقاف المؤقت
        if (timerInterval) {
            clearInterval(timerInterval);
        }
        
        // إعادة عنوان الصفحة
        document.title = document.title.replace(/\(\d+:\d+\)\s*/, '');
        
        // تعطيل جميع الأزرار
        prevBtn.disabled = true;
        nextBtn.disabled = true;
        submitBtnTop.disabled = true;
        
        // إرسال النموذج مباشرة
        document.getElementById('questionForm').submit();
    });

    // Close modal when clicking outside - NEW
    window.addEventListener('click', function(event) {
        if (event.target === confirmSubmitModal) {
            confirmSubmitModal.style.display = 'none';
        }
        if (event.target === timeEndModal) {
            timeEndModal.style.display = 'none';
        }
    });

    function updateSidebarProgress() {
        sidebarItems.forEach((li, i) => {
            let answered = false;
            if (cards[i].querySelector('.form-check-input[type="radio"]')) {
                let radios = cards[i].querySelectorAll('.form-check-input[type="radio"]');
                radios.forEach(r => { if (r.checked) answered = true; });
            } else {
                let textarea = cards[i].querySelector('.answer-textarea');
                if (textarea && textarea.value.trim().length > 0) answered = true;
            }
            li.classList.toggle('done', answered);
        });
    }

    function showQuestion(index) {
        cards.forEach((card, i) => {
            card.classList.toggle('active', i === index);
        });
        sidebarItems.forEach(li => li.classList.remove('active'));
        if (sidebarItems[index]) sidebarItems[index].classList.add('active');

        prevBtn.disabled = index === 0;
        nextBtn.style.display = index === cards.length - 1 ? 'none' : '';

        submitBtnTop.style.display = 'inline-block';
        submitBtnTop.disabled = false;

        stepInfo.textContent = (index + 1) + ' / ' + total;
    }

    function saveAndMove(direction) {
        updateSidebarProgress();
        let nextIndex = currentIndex + direction;
        if(nextIndex >= 0 && nextIndex < cards.length){
            showQuestion(nextIndex);
            currentIndex = nextIndex;
        }
    }

    prevBtn.onclick = () => saveAndMove(-1);
    nextBtn.onclick = () => saveAndMove(1);
    sidebarItems.forEach(item => {
        item.addEventListener('click', function () {
            saveAndMove(parseInt(this.dataset.index) - currentIndex);
        });
    });

    // Update sidebar progress as user types/clicks
    document.querySelectorAll('.form-check-input[type="radio"]').forEach(input => {
        input.addEventListener('change', updateSidebarProgress);
    });
    document.querySelectorAll('.answer-textarea').forEach(txt => {
        txt.addEventListener('input', updateSidebarProgress);
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.target.tagName === "TEXTAREA") return;
        if (e.key === "ArrowLeft" || e.key === "ArrowUp") { prevBtn.click(); }
        if (e.key === "ArrowRight" || e.key === "ArrowDown") { nextBtn.click(); }
    });

    // Initial setup
    updateSidebarProgress();
    showQuestion(0);
    
    // Start timer if time limit exists
    if (timeLimitMinutes > 0) {
        startTimer();
    }

    // Submit disables navigation, submit only once
    document.getElementById('questionForm').addEventListener('submit', function(e) {
        if (isTimeUp) {
            timeEndedField.value = '1';
        }
        
        // منع الإرسال المزدوج
        if (this.classList.contains('submitting')) {
            e.preventDefault();
            return;
        }
        
        this.classList.add('submitting');
    });
    
    // Handle browser tab close or refresh with time warning
    // تم التعديل هنا: نمنع الرسالة فقط إذا المستخدم أكد الإرسال
    window.addEventListener('beforeunload', function(e) {
        if (!userConfirmedSubmit && !isTimeUp && timeLimitMinutes > 0 && timeLeftSeconds > 0) {
            const message = 'لديك اختبار قيد التقدم! إذا غادرت الصفحة قد تفقد تقدمك.';
            e.returnValue = message;
            return message;
        }
        // إذا المستخدم أكد الإرسال، لا نعرض أي رسالة
    });
});
</script>
@endsection