@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4">
    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 shadow-2xl p-8 space-y-8">
        <!-- العودة لمحتوى الدورة -->
        <div class="flex items-center gap-2 mb-6">
            <a href="{{ route('courses.show', $course->id) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-300 dark:hover:text-white font-semibold flex items-center gap-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                العودة لمحتوى الدورة
            </a>
        </div>

        <!-- عنوان الدرس -->
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-blue-900 dark:text-blue-100 mb-2">
                {{ $lesson->title }}
            </h1>
            <div class="flex flex-col md:flex-row md:items-center gap-2 text-sm text-blue-700 dark:text-blue-300">
                <span class="font-medium">
                    اسم الدورة: <span class="text-blue-900 dark:text-blue-100">{{ $course->title }}</span>
                </span>
                <span class="font-medium">
                    المدرب: <span class="text-blue-700 dark:text-blue-100">{{ $course->teacher?->name ?? 'غير محدد' }}</span>
                </span>
            </div>
        </div>

        {{-- بيانات الدرس من الجدول --}}
        <div class="mb-6 flex flex-wrap gap-4 text-sm text-blue-800 dark:text-blue-300">
            <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-full flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12H9m0 0V6m0 6v6m5-12a9 9 0 11-6 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                رقم الدرس: <span class="font-bold">{{ $lesson->position ?? '-' }}</span>
            </span>
            <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-full flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l2.5 2.5M12 3v1M12 20v1M4.22 4.22l.71.71M18.36 18.36l.71.71M1 12h1M22 12h1M4.22 19.78l.71-.71M18.36 5.64l.71-.71" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                مدة الدرس: 
                <span class="font-bold">
                    @if($lesson->duration)
                        {{ formatDuration($lesson->duration * 60) }}
                    @else
                        <span class="italic text-xs text-blue-400">غير محددة</span>
                    @endif
                </span>
            </span>
            @if($lesson->content_path)
                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-full flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16V4a2 2 0 012-2h8m4 4v12a2 2 0 01-2 2H6a2 2 0 01-2-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    ملف الدرس: 
                    <a href="{{ Storage::url($lesson->content_path) }}" class="underline text-blue-600 dark:text-blue-200 hover:text-blue-900 dark:hover:text-blue-100" download target="_blank">
                        تحميل / فتح الملف
                    </a>
                </span>
            @endif
             
        </div>

        <!-- محتوى الدرس المرئي/المسموع -->
        @if($lesson->content_path)
            <div class="mb-8">
                <video controls class="w-full max-h-80 rounded-lg border border-blue-200 dark:border-blue-800 shadow">
                    <source src="{{ Storage::url($lesson->content_path) }}" type="video/mp4">
                    المتصفح لا يدعم تشغيل الفيديو.
                </video>
            </div>
        @endif


    @if($quizzes->count())
        <div class="mb-8">
            <h2 class="text-lg font-bold text-blue-800 dark:text-blue-100 mb-4">الاختبارات </h2>
            <div class="space-y-4">
                @foreach($quizzes as $quiz)
                    <div class="p-4 bg-blue-50 dark:bg-blue-950 border border-blue-200 dark:border-blue-700 rounded shadow">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <div class="text-md font-semibold text-blue-900 dark:text-blue-100">
                                    {{ $quiz->title }}
                                </div>
                                <div class="text-blue-500 text-sm mt-1 flex items-center gap-4">
                                    <span>
                                        <svg class="inline w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 8v4l2.5 2.5M12 3v1M12 20v1M4.22 4.22l.71.71M18.36 18.36l.71.71M1 12h1M22 12h1M4.22 19.78l.71-.71M18.36 5.64l.71-.71" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        المدة: 
                                        @if($quiz->time_limit)
                                            <span>{{ $quiz->time_limit }} دقيقة</span>
                                        @else
                                            <span class="italic text-xs text-blue-400">غير محددة</span>
                                        @endif
                                    </span>
                                    @if($quiz->auto_grading)
                                        <span class="px-2 py-0.5 bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-200 text-xs rounded-full ml-2">
                                            التصحيح: <span class="font-bold">ذكاء اصطناعي</span>
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-200 text-xs rounded-full ml-2">
                                            التصحيح: <span class="font-bold">من قبل المدرس/ة</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <form method="POST" action="{{ route('quizzes.start', $quiz->id) }}">
                                    @csrf
                                    <button type="submit"
                                        class="inline-block px-4 py-2 bg-blue-600 text-white font-bold rounded hover:bg-blue-700 transition">
                                        ابدأ الاختبار
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="mb-8">
            <p class="text-blue-400 text-center italic">لا يوجد اختبارات مرتبطة بهذا الدرس حالياً.</p>
        </div>
    @endif
        
    </div>
</div>
@endsection
