@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4">
    <div class="rounded-2xl bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 shadow-2xl p-8 space-y-8">

        {{-- العنوان وصورة الدورة --}}
        <div class="flex flex-col md:flex-row items-start md:items-center gap-8 mb-6">
            <img
                class="w-36 h-36 rounded-2xl object-cover border-2 border-blue-200 dark:border-blue-900 shadow-lg"
                src="{{ $course->thumbnail ? Storage::url($course->thumbnail) : 'https://ui-avatars.com/api/?background=98c6fa&color=3150a4&name=' . urlencode($course->title) }}"
                alt="صورة الدورة"
            >

            <div class="flex-1 space-y-2">
                <h1 class="text-3xl font-bold text-blue-900 dark:text-blue-100">
                    {{ $course->title }}
                </h1>

                <div class="flex flex-wrap gap-4 text-sm">
                    <div>
                        <span class="font-semibold text-blue-600 dark:text-blue-300">المدرّب:</span>
                        <span class="text-blue-800 dark:text-blue-200">
                            {{ $course->teacher?->name ?? 'غير محدد' }}
                        </span>
                    </div>

                    <div>
                        <span class="font-semibold text-blue-600 dark:text-blue-300">المستوى:</span>
                        <span class="text-blue-800 dark:text-blue-200">
                            {{ $course->level ?: 'عام' }}
                        </span>
                    </div>

                    <div>
                        <span class="font-semibold text-blue-600 dark:text-blue-300">اللغة:</span>
                        <span class="text-blue-800 dark:text-blue-200">
                            {{ strtoupper($course->language) }}
                        </span>
                    </div>
                </div>

                <div class="mt-2 text-blue-600 dark:text-blue-400 font-bold">
                    مجاناً لفترة محدودة · {{ $course->lessons->count() }} درس
                </div>
            </div>
        </div>

        {{-- فيديو تعريفي --}}
        @if($course->promo_video)
            <div>
                <h2 class="font-semibold text-blue-900 dark:text-blue-100 mb-2">
                    فيديو تعريفي عن الدورة
                </h2>
                <video controls class="w-full rounded-lg border">
                    <source src="{{ Storage::url($course->promo_video) }}" type="video/mp4">
                </video>
            </div>
        @endif

        {{-- محتوى الدروس / الاشتراك --}}
        @if($isEnrolled)

            {{-- محتوى الدروس --}}
            <div class="mt-10">
                <h2 class="mb-4 text-2xl font-bold text-blue-900 dark:text-blue-100">
                    محتوى الدروس
                </h2>

                <div class="overflow-x-auto rounded-lg border bg-blue-50 dark:bg-slate-800">
                    <table class="w-full text-right">
                        <thead>
                            <tr class="border-b">
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">عنوان الدرس</th>
                                <th class="px-4 py-3">المدة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($course->lessons as $i => $lesson)
                                <tr class="border-t hover:bg-blue-100/30 dark:hover:bg-blue-900/30">
                                    <td class="px-4 py-2">{{ $i + 1 }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('courses.lessons.show', [$course->id, $lesson->id]) }}"
                                           class="text-blue-700 dark:text-blue-400 hover:underline">
                                            {{ $lesson->title }}    
                                        </a>
                                    </td>
                                    <td class="px-4 py-2 text-sm">
                                        {{ $lesson->duration ? formatDuration($lesson->duration * 60) : 'غير محددة' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        @else

            {{-- كرت الاشتراك --}}
            <div class="mt-12">
                <div class="rounded-2xl border bg-blue-50 dark:bg-slate-800 p-8 text-center shadow-lg">
                    <h3 class="text-2xl font-bold text-blue-900 dark:text-blue-100 mb-2">
                        اشترك لفتح محتوى الدورة
                    </h3>

                    <p class="text-blue-700 dark:text-blue-300 mb-6">
                        اشترك الآن للوصول إلى جميع الدروس والكويزات.
                    </p>

                    @auth
                        <form method="POST" action="{{ route('courses.enroll', $course->id) }}">
                            @csrf
                            <button
                                class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 font-bold transition">
                                اشترك الآن
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 font-bold transition inline-block">
                            سجّل دخولك للاشتراك
                        </a>
                    @endauth
                </div>
            </div>

        @endif

    </div>
</div>
@endsection
