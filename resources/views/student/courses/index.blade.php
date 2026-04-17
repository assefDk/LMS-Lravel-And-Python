@extends('layouts.app')

@section('content')
<style>
    :root {
        --brand-50: #eef2ff;
        --brand-100: #e0e7ff;
        --brand-400: #6366f1;
        --brand-500: #4f46e5;
        --brand-700: #3730a3;
    }
    
    body {
        background: radial-gradient(circle at top, #1f2937, #0f172a 60%) !important;
        min-height: 100vh;
        font-family: 'Baloo Bhaijaan 2', 'Tajawal', sans-serif;
    }
    
    .quiz-wrapper {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 2.5rem;
        background: rgba(15, 23, 42, 0.8);
        border: 1px solid rgba(148, 163, 184, 0.15);
        border-radius: 24px;
        box-shadow: 0 25px 80px rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(10px);
        position: relative;
        color: #f8fafc;
    }
    
    .quiz-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid rgba(148, 163, 184, 0.1);
        flex-wrap: wrap;
    }
    
    .quiz-header .quiz-title-group {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
    }
    
    .quiz-header .quiz-badge {
        font-size: 1.1rem;
        background: linear-gradient(135deg, var(--brand-500), var(--brand-700));
        color: white;
        padding: 0.5rem 1.2rem;
        border-radius: 20px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }
    
    /* Timer Styling */
    .timer-container {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        background: linear-gradient(135deg, #92400e, #b45309);
        padding: 0.6rem 1.2rem;
        border-radius: 20px;
        border: 1px solid rgba(245, 158, 11, 0.3);
        box-shadow: 0 4px 12px rgba(180, 83, 9, 0.3);
    }
    
    .timer-warning {
        background: linear-gradient(135deg, #b91c1c, #dc2626);
        border-color: rgba(239, 68, 68, 0.3);
        animation: pulse 1s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }
    
    .quiz-header .btn-submit-top {
        background: linear-gradient(135deg, var(--brand-500), var(--brand-700));
        color: white;
        font-size: 1.05rem;
        font-weight: 700;
        padding: 0.8rem 2rem;
        border-radius: 9999px;
        border: none;
        transition: all 0.2s;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        cursor: pointer;
    }
    
    .quiz-header .btn-submit-top:hover:not(:disabled) {
        background: linear-gradient(135deg, var(--brand-400), var(--brand-600));
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }
    
    .quiz-header .btn-submit-top:disabled {
        background: #475569 !important;
        color: #94a3b8 !important;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }
    
    .quiz-main {
        display: flex;
        flex-direction: row-reverse;
        gap: 3rem;
    }
    
    @media (max-width: 991px) {
        .quiz-main {
            flex-direction: column;
            gap: 2rem;
        }
        
        .quiz-header {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }
        
        .timer-container {
            order: 2;
            justify-content: center;
        }
    }
    
    /* Sidebar Styles */
    .sidebar-questions {
        flex: 0 0 280px;
        background: rgba(30, 41, 59, 0.7);
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid rgba(148, 163, 184, 0.15);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    
    .sidebar-questions h5 {
        font-weight: 700;
        margin-bottom: 1.5rem;
        text-align: center;
        color: var(--brand-100);
        font-size: 1.3rem;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    }
    
    .question-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.8rem;
    }
    
    .question-list li {
        padding: 1rem;
        background: rgba(45, 55, 75, 0.5);
        border-radius: 14px;
        cursor: pointer;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.2s;
        border: 2px solid transparent;
        text-align: center;
        color: #cbd5e1;
        position: relative;
    }
    
    .question-list li.active, .question-list li:focus {
        border-color: var(--brand-400);
        background: linear-gradient(135deg, var(--brand-500), var(--brand-700));
        color: white;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }
    
    .question-list li.done:not(.active) {
        border-color: #10b981 !important;
        background: linear-gradient(135deg, #065f46, #047857);
        color: white;
    }
    
    .question-list li:hover:not(.active):not(.done) {
        background: rgba(79, 70, 229, 0.2);
        color: #e2e8f0;
        border-color: rgba(79, 70, 229, 0.3);
    }
    
    /* Questions Area Styles */
    .questions-area {
        flex: 1 1 auto;
        min-width: 0;
        width: 100%;
    }
    
    .question-view-card {
        border-radius: 20px;
        background: rgba(30, 41, 59, 0.7);
        border: 1px solid rgba(148, 163, 184, 0.15);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        position: relative;
        overflow: hidden;
        display: none;
        backdrop-filter: blur(10px);
    }
    
    .question-view-card.active {
        display: block;
        animation: slideIn 0.3s;
    }
    
    @keyframes slideIn {
        0% { opacity: 0; transform: translateX(20px); }
        100% { opacity: 1; transform: translateX(0); }
    }
    
    .question-header {
        background: linear-gradient(135deg, var(--brand-500), var(--brand-700));
        color: white;
        font-size: 1.2rem;
        font-weight: bold;
        text-align: right;
        padding: 1.2rem 2rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    }
    
    .question-body {
        padding: 2rem;
    }
    
    .question-text {
        font-size: 1.3rem;
        font-weight: 600;
        color: #f1f5f9;
        text-align: right;
        margin-bottom: 2rem;
        line-height: 1.8;
    }
    
    /* Form Elements */
    .form-check {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 1rem;
        background: rgba(45, 55, 75, 0.5);
        border-radius: 12px;
        border: 1px solid rgba(148, 163, 184, 0.1);
        transition: all 0.2s;
    }
    
    .form-check:hover {
        background: rgba(79, 70, 229, 0.1);
        border-color: rgba(79, 70, 229, 0.3);
    }
    
    .form-check-input[type="radio"] {
        accent-color: var(--brand-500);
        transition: all 0.2s;
        width: 22px;
        height: 22px;
        margin-top: 0.2rem;
        border-radius: 50%;
        outline: none;
        cursor: pointer;
    }
    
    .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
    }
    
    .form-check-label {
        font-size: 1.1rem;
        color: #e2e8f0;
        font-weight: 500;
        padding-top: 0.1rem;
        user-select: text;
        cursor: pointer;
        flex: 1;
    }
    
    .answer-textarea {
        min-height: 120px;
        width: 100%;
        border-radius: 14px;
        border: 1.5px solid var(--brand-500);
        padding: 1rem;
        font-size: 1.1rem;
        background: rgba(30, 41, 59, 0.8);
        color: #f1f5f9;
        transition: all 0.2s;
        resize: vertical;
        outline: none;
        font-family: 'Baloo Bhaijaan 2', 'Tajawal', sans-serif;
    }
    
    .answer-textarea:focus {
        border-color: var(--brand-400);
        background: rgba(30, 41, 59, 1);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }
    
    /* Navigation Buttons */
    .navigation-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 2.5rem;
        padding: 1rem;
        background: rgba(30, 41, 59, 0.5);
        border-radius: 16px;
        border: 1px solid rgba(148, 163, 184, 0.1);
    }
    
    .navigation-buttons .btn {
        padding: 0.8rem 2.5rem;
        font-size: 1.1rem;
        border-radius: 9999px;
        border: none;
        font-weight: 700;
        transition: all 0.2s;
        cursor: pointer;
        font-family: 'Baloo Bhaijaan 2', 'Tajawal', sans-serif;
    }
    
    .navigation-buttons .btn:disabled {
        background: #475569 !important;
        color: #94a3b8 !important;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }
    
    .navigation-buttons .btn-primary {
        background: linear-gradient(135deg, var(--brand-500), var(--brand-700));
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
    
    .navigation-buttons .btn-primary:hover:not(:disabled) {
        background: linear-gradient(135deg, var(--brand-400), var(--brand-600));
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }
    
    .navigation-buttons .btn-secondary {
        background: rgba(45, 55, 75, 0.8);
        color: #cbd5e1;
        border: 1px solid rgba(148, 163, 184, 0.3);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .navigation-buttons .btn-secondary:hover:not(:disabled) {
        background: rgba(79, 70, 229, 0.1);
        color: #e2e8f0;
        border-color: rgba(79, 70, 229, 0.3);
    }
    
    .step-indicator {
        text-align: center;
        color: #94a3b8;
        font-size: 1rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        background: rgba(45, 55, 75, 0.5);
        border-radius: 12px;
        border: 1px solid rgba(148, 163, 184, 0.1);
    }
    
    /* Scrollbar Styling */
    .sidebar-questions ul {
        max-height: 60vh;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: var(--brand-500) rgba(30, 41, 59, 0.5);
    }
    
    .sidebar-questions ul::-webkit-scrollbar {
        width: 8px;
        background: rgba(30, 41, 59, 0.5);
        border-radius: 4px;
    }
    
    .sidebar-questions ul::-webkit-scrollbar-thumb {
        background: var(--brand-500);
        border-radius: 4px;
    }
    
    /* Modals */
    .time-end-modal,
    .confirm-submit-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.75);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(5px);
    }
    
    .time-end-content,
    .confirm-submit-content {
        background: rgba(15, 23, 42, 0.95);
        padding: 3rem;
        border-radius: 24px;
        text-align: center;
        max-width: 450px;
        width: 90%;
        border: 1px solid rgba(148, 163, 184, 0.2);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        animation: modalIn 0.3s;
    }
    
    @keyframes modalIn {
        from { opacity: 0; transform: translateY(-20px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    
    .time-end-icon,
    .confirm-submit-icon {
        font-size: 4rem;
        margin-bottom: 1.5rem;
    }
    
    .time-end-icon {
        color: #ef4444;
    }
    
    .confirm-submit-icon {
        color: #fbbf24;
    }
    
    .time-end-title,
    .confirm-submit-title {
        font-size: 1.8rem;
        color: #f1f5f9;
        margin-bottom: 1rem;
        font-weight: 700;
    }
    
    .time-end-message,
    .confirm-submit-message {
        font-size: 1.1rem;
        color: #cbd5e1;
        margin-bottom: 2rem;
        line-height: 1.6;
    }
    
    .time-end-button,
    .confirm-submit-actions button {
        padding: 0.8rem 2.5rem;
        font-size: 1.1rem;
        border-radius: 9999px;
        border: none;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        font-family: 'Baloo Bhaijaan 2', 'Tajawal', sans-serif;
    }
    
    .time-end-button {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }
    
    .time-end-button:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
    }
    
    .confirm-submit-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-top: 1.5rem;
    }
    
    .confirm-submit-cancel {
        background: rgba(45, 55, 75, 0.8);
        color: #cbd5e1;
        border: 1px solid rgba(148, 163, 184, 0.3);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .confirm-submit-cancel:hover {
        background: rgba(71, 85, 105, 0.8);
        color: #e2e8f0;
        transform: translateY(-2px);
    }
    
    .confirm-submit-confirm {
        background: linear-gradient(135deg, var(--brand-500), var(--brand-700));
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
    
    .confirm-submit-confirm:hover {
        background: linear-gradient(135deg, var(--brand-400), var(--brand-600));
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }
</style>

<!-- Modals -->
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
        action="{{ route('quizzes.submit', [$quiz->id, $attempt->id]) }}">
        @csrf
        <input type="hidden" name="time_ended" id="timeEnded" value="0">

        <div class="quiz-header">
            <div class="quiz-title-group">
                <span class="quiz-badge">
                    {{ $quiz->title }}
                </span>
                @if($quiz->time_limit)
                    <div class="timer-container" id="timerContainer">
                        <span class="timer-icon">⏱️</span>
                        <span class="timer-text" id="timerDisplay">00:00</span>
                    </div>
                @endif
            </div>
            <button type="button" id="submitBtnTop" class="btn-submit-top">
                إنهاء الاختبار
            </button>
        </div>

        <div class="quiz-main">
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
    
    const timeLimitMinutes = {{ $quiz->time_limit ?? 0 }};
    const timerDisplay = document.getElementById('timerDisplay');
    const timerContainer = document.getElementById('timerContainer');
    const timeEndedField = document.getElementById('timeEnded');
    const timeEndModal = document.getElementById('timeEndModal');
    const timeEndBtn = document.getElementById('timeEndBtn');
    
    const confirmSubmitModal = document.getElementById('confirmSubmitModal');
    const cancelSubmitBtn = document.getElementById('cancelSubmitBtn');
    const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');
    const unansweredCountElement = document.getElementById('unansweredCount');
    
    let currentIndex = 0;
    let timerInterval = null;
    let timeLeftSeconds = timeLimitMinutes * 60;
    let isTimeUp = false;
    let userConfirmedSubmit = false;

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
        
        document.title = `(${minutes}:${seconds.toString().padStart(2, '0')}) ${document.title.split(')').pop() || 'الاختبار'}`;
    }
    
    function handleTimeUp() {
        timeEndModal.style.display = 'flex';
        
        document.querySelectorAll('input, textarea, button').forEach(el => {
            if (el.id !== 'timeEndBtn') el.disabled = true;
        });
        
        timeEndedField.value = '1';
        
        setTimeout(() => {
            if (!document.querySelector('#questionForm').checkValidity()) {
                document.querySelector('#questionForm').reportValidity();
            }
            document.getElementById('questionForm').submit();
        }, 3000);
    }
    
    timeEndBtn.addEventListener('click', function() {
        timeEndModal.style.display = 'none';
        document.getElementById('questionForm').submit();
    });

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

    function updateUnansweredCount() {
        const unanswered = countUnansweredQuestions();
        if (unanswered > 0) {
            unansweredCountElement.textContent = `لديك ${unanswered} سؤال لم يتم الإجابة عليه.`;
        } else {
            unansweredCountElement.textContent = 'لقد أجبت على جميع الأسئلة.';
        }
    }

    submitBtnTop.addEventListener('click', function() {
        updateUnansweredCount();
        confirmSubmitModal.style.display = 'flex';
    });

    cancelSubmitBtn.addEventListener('click', function() {
        confirmSubmitModal.style.display = 'none';
    });

    confirmSubmitBtn.addEventListener('click', function() {
        userConfirmedSubmit = true;
        confirmSubmitModal.style.display = 'none';
        
        if (timerInterval) {
            clearInterval(timerInterval);
        }
        
        document.title = document.title.replace(/\(\d+:\d+\)\s*/, '');
        
        prevBtn.disabled = true;
        nextBtn.disabled = true;
        submitBtnTop.disabled = true;
        
        document.getElementById('questionForm').submit();
    });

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

    document.querySelectorAll('.form-check-input[type="radio"]').forEach(input => {
        input.addEventListener('change', updateSidebarProgress);
    });
    
    document.querySelectorAll('.answer-textarea').forEach(txt => {
        txt.addEventListener('input', updateSidebarProgress);
    });

    document.addEventListener('keydown', function(e) {
        if (e.target.tagName === "TEXTAREA") return;
        if (e.key === "ArrowLeft" || e.key === "ArrowUp") { prevBtn.click(); }
        if (e.key === "ArrowRight" || e.key === "ArrowDown") { nextBtn.click(); }
    });

    updateSidebarProgress();
    showQuestion(0);
    
    if (timeLimitMinutes > 0) {
        startTimer();
    }

    document.getElementById('questionForm').addEventListener('submit', function(e) {
        if (isTimeUp) {
            timeEndedField.value = '1';
        }
        
        if (this.classList.contains('submitting')) {
            e.preventDefault();
            return;
        }
        
        this.classList.add('submitting');
    });
    
    window.addEventListener('beforeunload', function(e) {
        if (!userConfirmedSubmit && !isTimeUp && timeLimitMinutes > 0 && timeLeftSeconds > 0) {
            const message = 'لديك اختبار قيد التقدم! إذا غادرت الصفحة قد تفقد تقدمك.';
            e.returnValue = message;
            return message;
        }
    });
});
</script>
@endsection