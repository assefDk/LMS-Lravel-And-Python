@extends('teacher.layouts.app')

@section('content')
<div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-6 max-w-2xl mx-auto">

    <div class="flex items-center justify-between">
        <h2 class="text-xl text-white">
            إضافة سؤال جديد للاختبار:
            <span class="font-semibold">{{ $quiz->title ?? 'بدون عنوان' }}</span>
        </h2>
        <a href="{{ route('teacher.quiz_questions.index', $quiz->id) }}"
           class="px-4 py-2 rounded-full bg-slate-600 hover:bg-slate-500 text-white text-sm transition">
            رجوع
        </a>
    </div>

    {{-- Errors --}}
    @if ($errors->any())
        <div class="bg-rose-200 text-rose-900 rounded-lg p-4">
            <b>يوجد أخطاء:</b>
            <ul class="mt-2 list-disc pr-6">
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('teacher.quiz_questions.store', $quiz->id) }}"
          class="space-y-6 mt-6">
        @csrf

        {{-- AI Box --}}
        <div class="rounded-xl bg-blue-950/30 border border-blue-900/20 p-4 mb-6">
            <label class="block mb-2 text-slate-200">محتوى السؤال (للذكاء الاصطناعي)</label>
            <textarea name="question_text_ai"
                      rows="2"
                      class="w-full rounded-lg bg-slate-900/60 border border-white/10 text-white p-3 resize-none"
                      style="min-height:48px"></textarea>

            <button type="button"
                    id="generate-ai-btn"
                    class="w-full px-5 py-2 rounded bg-blue-700 hover:bg-blue-800 transition text-white font-bold mt-3">
                إنشاء السؤال
            </button>
        </div>

        {{-- Question --}}
        <div>
            <label class="block mb-2 text-slate-200">نص السؤال</label>
            <textarea name="question_text"
                      id="main-question-text"
                      rows="4"
                      class="w-full rounded-lg bg-slate-900/60 border border-white/10 text-white p-3"
                      required>{{ old('question_text') }}</textarea>
        </div>

        {{-- Type --}}
        <div>
            <label class="block mb-2 text-slate-200">نوع الجواب</label>
            <select name="type" id="type"
                    class="w-full rounded-lg bg-slate-900/60 border border-white/10 text-white p-2">
                <option value="mcq" {{ old('type','mcq')=='mcq'?'selected':'' }}>
                    اختيار من متعدد
                </option>
                <option value="text" {{ old('type')=='text'?'selected':'' }}>
                    جواب نصي
                </option>
            </select>
        </div>

        {{-- MCQ --}}
        <div id="mcq-fields" style="display:none">
            <label class="block mb-2 text-slate-200">
                الخيارات (اختر جوابًا واحدًا صحيحًا)
            </label>

            <div id="choices-wrapper" class="space-y-2">
                @php
                    $oldChoices = old('choices_json', ['', '', '', '']);
                    $oldAnswer = old('answer_key_json');
                @endphp

                @for($i=0;$i<4;$i++)
                    <div class="flex items-center gap-2">
                        <input type="text"
                               name="choices_json[]"
                               class="flex-1 rounded bg-slate-800 border border-white/10 text-white px-2 py-1"
                               placeholder="الخيار {{ $i+1 }}"
                               value="{{ $oldChoices[$i] ?? '' }}">

                        <label class="flex items-center gap-1 text-slate-200 text-sm">
                            <input type="radio"
                                   name="answer_key_json"
                                   value="{{ $i }}"
                                   {{ (string)$oldAnswer === (string)$i ? 'checked' : '' }}>
                            صحيح
                        </label>
                    </div>
                @endfor
            </div>

            {{-- زر إضافة خيار جديد --}}
            <button type="button"
                    id="add-choice-btn"
                    class="mt-2 px-3 py-1 rounded bg-slate-700 text-white text-xs">
                إضافة خيار
            </button>
        </div>

        {{-- Text Answer --}}
        <div id="text-answer-field" style="display:none">
            <label class="block mb-2 text-slate-200">الإجابة النموذجية</label>
            <textarea name="answer_key_json"
                      rows="3"
                      class="w-full rounded-lg bg-slate-800 border border-white/10 text-white p-3">{{ old('answer_key_json') }}</textarea>
        </div>

        {{-- Points --}}
        <div class="flex items-center gap-3">
            <label class="text-slate-200">الدرجة</label>
            <input type="number"
                   name="points"
                   min="1"
                   value="{{ old('points',1) }}"
                   class="w-24 rounded bg-slate-900 border border-white/10 text-white px-2 py-1">
        </div>

        <button class="w-full py-2 rounded bg-teacher text-white font-semibold mt-4">
            حفظ السؤال
        </button>

    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const typeSelect = document.getElementById('type');
    const mcqFields = document.getElementById('mcq-fields');
    const textField = document.getElementById('text-answer-field');
    const aiBtn = document.getElementById('generate-ai-btn');
    const aiTextarea = document.querySelector('textarea[name="question_text_ai"]');
    const mainTextarea = document.getElementById('main-question-text');
    const choicesWrapper = document.getElementById('choices-wrapper');
    const addBtn = document.getElementById('add-choice-btn');

    function toggleFields() {
        const radios = document.querySelectorAll('input[type="radio"][name="answer_key_json"]');
        const textarea = textField.querySelector('textarea');

        if (typeSelect.value === 'mcq') {
            mcqFields.style.display = 'block';
            textField.style.display = 'none';

            if (textarea) textarea.disabled = true;
            radios.forEach(r => r.disabled = false);
        } else {
            mcqFields.style.display = 'none';
            textField.style.display = 'block';

            if (textarea) textarea.disabled = false;
            radios.forEach(r => r.disabled = true);
        }
    }

    // تهيئة الحقول أول مرة
    toggleFields();
    
    // تغيير نوع السؤال
    typeSelect.addEventListener('change', toggleFields);

    // زر إضافة خيار جديد
    if (addBtn) {
        addBtn.addEventListener('click', function () {
            const index = choicesWrapper.children.length;

            const div = document.createElement('div');
            div.className = 'flex items-center gap-2';

            div.innerHTML = `
                <input type="text"
                       name="choices_json[]"
                       class="flex-1 rounded bg-slate-800 border border-white/10 text-white px-2 py-1"
                       placeholder="الخيار ${index + 1}">
                <label class="flex items-center gap-1 text-slate-200 text-sm">
                    <input type="radio" name="answer_key_json" value="${index}">
                    صحيح
                </label>
            `;

            choicesWrapper.appendChild(div);
            toggleFields(); // إعادة تفعيل الحقول
        });
    }

    // زر الذكاء الاصطناعي
    aiBtn.addEventListener('click', async function () {

        if (!aiTextarea.value.trim()) {
            alert('اكتب محتوى السؤال أولاً');
            return;
        }

        aiBtn.disabled = true;
        aiBtn.innerText = 'جاري الإنشاء...';

        try {
            const res = await fetch("{{ route('teacher.quiz_questions.ai') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    question_text: aiTextarea.value,
                    type: typeSelect.value
                })
            });

            if (!res.ok) {
                throw new Error('فشل الاتصال بالسيرفر');
            }

            const data = await res.json();

            mainTextarea.value = data.question || '';

            // تغيير نوع السؤال إذا كان مختلفاً
            if (data.type && data.type !== typeSelect.value) {
                typeSelect.value = data.type;
                toggleFields();
            }

            // معالجة الأسئلة متعددة الخيارات
            if (data.type === 'mcq' && data.choices) {
                // تفريغ الخيارات الحالية
                choicesWrapper.innerHTML = '';
                
                // إضافة الخيارات الجديدة
                data.choices.forEach((choice, index) => {
                    const div = document.createElement('div');
                    div.className = 'flex items-center gap-2';

                    div.innerHTML = `
                        <input type="text"
                               name="choices_json[]"
                               class="flex-1 rounded bg-slate-800 border border-white/10 text-white px-2 py-1"
                               value="${choice}">
                        <label class="flex items-center gap-1 text-slate-200 text-sm">
                            <input type="radio" 
                                   name="answer_key_json" 
                                   value="${index}"
                                   ${index == data.correct_index ? 'checked' : ''}>
                            صحيح
                        </label>
                    `;

                    choicesWrapper.appendChild(div);
                });

                // إعادة تفعيل الحقول
                toggleFields();
            }

            // معالجة الأسئلة النصية
            if (data.type === 'text' && data.answer) {
                const textAnswer = document.querySelector('textarea[name="answer_key_json"]');
                if (textAnswer) {
                    textAnswer.value = data.answer;
                    toggleFields();
                }
            }

        } catch (e) {
            alert('فشل الاتصال بسيرفر الذكاء الاصطناعي');
            console.error(e);
        }

        aiBtn.disabled = false;
        aiBtn.innerText = 'إنشاء السؤال';
    });

});
</script>
@endpush