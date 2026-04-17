@extends('teacher.layouts.app')

@section('content')
<div class="rounded-3xl bg-white/5 border border-white/10 p-6 max-w-lg mx-auto shadow-lg">
    <h2 class="text-2xl text-white font-bold mb-6 text-center">تعديل بيانات الاختبار</h2>

    <form action="{{ route('teacher.quizzes.update', $quiz->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- hidden lesson_id -->
        <input type="hidden" name="lesson_id" value="{{ $quiz->lesson_id }}">

        <!-- عنوان الاختبار -->
        <div>
            <label for="title" class="block mb-2 text-white text-sm font-semibold">عنوان الاختبار</label>
            <input type="text" name="title" id="title"
                value="{{ old('title', $quiz->title) }}"
                class="block w-full rounded-xl px-4 py-2 bg-slate-800/90 border border-slate-600 focus:border-amber-400 focus:ring-2 focus:ring-amber-300 text-white text-base placeholder:text-slate-400 shadow-md transition"
                required maxlength="255" placeholder="أدخل عنوان الاختبار">
            @error('title')
                <div class="text-xs text-rose-400 mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- زمن الحل -->
        <div>
            <label for="time_limit" class="block mb-2 text-white text-sm font-semibold">
                زمن الحل (بالدقائق)
                <span class="text-slate-400 text-xs">(اختياري)</span>
            </label>
            <input type="number" name="time_limit" id="time_limit"
                value="{{ old('time_limit', $quiz->time_limit) }}"
                class="block w-full rounded-xl px-4 py-2 bg-slate-800/90 border border-slate-600 focus:border-amber-400 focus:ring-2 focus:ring-amber-300 text-white text-base placeholder:text-slate-400 shadow-md transition"
                min="1" placeholder="مثلاً: 30">
            @error('time_limit')
                <div class="text-xs text-rose-400 mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- التصحيح التلقائي -->
        <div>
            <label class="flex items-center cursor-pointer select-none text-white text-sm">
                <div class="relative">
                    <input type="checkbox" name="auto_grading" value="1"
                        class="sr-only peer"
                        {{ old('auto_grading', $quiz->auto_grading) ? 'checked' : '' }}>

                    <!-- الخلفية -->
                    <div
                        class="w-12 h-6 bg-slate-700 rounded-full shadow-inner peer-checked:bg-amber-400 transition-colors duration-300">
                    </div>

                    <!-- الزر -->
                    <div
                        class="absolute left-0 top-0 w-6 h-6 bg-white rounded-full shadow transform peer-checked:translate-x-6 transition-transform duration-300">
                    </div>
                </div>
                <span class="ml-3 font-medium">تفعيل التصحيح التلقائي</span>
            </label>
            @error('auto_grading')
                <div class="text-xs text-rose-400 mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- الأزرار -->
        <div class="flex items-center gap-3 mt-6 justify-center">
            <button type="submit"
                class="px-6 py-2 rounded-full bg-amber-500 hover:bg-amber-400 text-white text-sm font-bold shadow-lg transition">
                تحديث
            </button>
            <a href="{{ url()->previous() }}"
                class="px-4 py-2 rounded-full bg-slate-600 hover:bg-slate-500 text-white text-sm shadow-md transition">
                إلغاء
            </a>
        </div>
    </form>
</div>
@endsection
