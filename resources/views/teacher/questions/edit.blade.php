@extends('teacher.layouts.app')

@section('content')
<div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-6 max-w-2xl mx-auto">

    <div class="flex items-center justify-between">
        <h2 class="text-xl text-white">
            تعديل سؤال للاختبار:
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

    {{-- ================= PHP FIX ================= --}}
    @php
        // تجهيز الجواب النصي سواء كان String أو Array
        if (old('answer_key_json') !== null) {
            if (is_array(old('answer_key_json'))) {
                $textAnswer = old('answer_key_json')[0] ?? '';
            } else {
                $textAnswer = old('answer_key_json');
            }
        } else {
            if (is_array($question->answer_key_json)) {
                $textAnswer = $question->answer_key_json[0] ?? '';
            } else {
                $textAnswer = $question->answer_key_json ?? '';
            }
        }
    @endphp
    {{-- ================================================= --}}

    <form method="POST"
          action="{{ route('teacher.quiz_questions.update', [$quiz->id, $question->id]) }}"
          class="space-y-5"
          id="question-form">
        @csrf
        @method('PUT')

        {{-- Question --}}
        <div>
            <label class="block mb-2 text-slate-200">نص السؤال</label>
            <textarea name="question_text"
                      rows="4"
                      class="w-full rounded-lg bg-slate-900/60 border border-white/10 text-white p-3"
                      required>{{ old('question_text', $question->question_text) }}</textarea>
        </div>

        {{-- Type --}}
        <div>
            <label class="block mb-2 text-slate-200">نوع السؤال</label>
            <select name="type" id="type"
                    class="w-full rounded-lg bg-slate-900/60 border border-white/10 text-white p-2">
                <option value="mcq" {{ old('type', $question->type)=='mcq'?'selected':'' }}>
                    اختيار من متعدد
                </option>
                <option value="text" {{ old('type', $question->type)=='text'?'selected':'' }}>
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
                    $oldChoices = old(
                        'choices_json',
                        is_array($question->choices_json) ? $question->choices_json : ['', '', '', '']
                    );

                    $oldAnswer = old(
                        'answer_key_json',
                        is_array($question->answer_key_json) ? $question->answer_key_json : null
                    );

                    for ($fill = count($oldChoices); $fill < 4; $fill++) {
                        $oldChoices[] = '';
                    }
                @endphp

                @for ($i = 0; $i < count($oldChoices); $i++)
                    <div class="flex items-center gap-2">
                        <input type="text"
                               name="choices_json[]"
                               class="flex-1 rounded bg-slate-800 border border-white/10 text-white px-2 py-1"
                               placeholder="الخيار {{ $i + 1 }}"
                               value="{{ $oldChoices[$i] }}">

                        <label class="flex items-center gap-1 text-slate-200 text-sm">
                            <input type="radio"
                                   name="answer_key_json"
                                   value="{{ $i }}"
                                   {{ (string)($oldAnswer[0] ?? '') === (string)$i ? 'checked' : '' }}>
                            صحيح
                        </label>
                    </div>
                @endfor
            </div>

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
                      class="w-full rounded-lg bg-slate-800 border border-white/10 text-white p-3">{{ $textAnswer }}</textarea>
        </div>

        {{-- Points --}}
        <div class="flex items-center gap-3">
            <label class="text-slate-200">الدرجة</label>
            <input type="number"
                   name="points"
                   min="1"
                   value="{{ old('points', $question->points) }}"
                   class="w-24 rounded bg-slate-900 border border-white/10 text-white px-2 py-1">
        </div>

        <button class="w-full py-2 rounded bg-teacher text-white font-semibold">
            تحديث السؤال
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
    const choicesWrapper = document.getElementById('choices-wrapper');
    const addBtn = document.getElementById('add-choice-btn');

    function toggleFields() {
        const radios = document.querySelectorAll('input[type="radio"][name="answer_key_json"]');
        const textarea = textField.querySelector('textarea');

        if (typeSelect.value === 'mcq') {
            mcqFields.style.display = 'block';
            textField.style.display = 'none';

            textarea.disabled = true;
            radios.forEach(r => r.disabled = false);
        } else {
            mcqFields.style.display = 'none';
            textField.style.display = 'block';

            textarea.disabled = false;
            radios.forEach(r => r.disabled = true);
        }
    }

    toggleFields();
    typeSelect.addEventListener('change', toggleFields);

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
        toggleFields();
    });

});
</script>
@endpush
