@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-4">

    <div class="flex items-center gap-6 mb-8">
        <div>
            <img 
                class="w-24 h-24 rounded-full object-cover border-4 border-blue-200 dark:border-blue-800 shadow"
                src="{{ $teacher->profile && $teacher->profile->avatar ? Storage::url($teacher->profile->avatar) : 'https://ui-avatars.com/api/?background=98c6fa&color=3150a4&name=' . urlencode($teacher->name) }}" 
                alt="{{ $teacher->name }}"
            >
        </div>
        <div>
            <h2 class="text-3xl md:text-4xl font-bold text-blue-900 dark:text-blue-100 mb-1">{{ $teacher->name }}</h2>
            @if($teacher->profile && $teacher->profile->bio)
                <div class="text-blue-700 dark:text-blue-300 text-base mt-2 max-w-xl">{{ $teacher->profile->bio }}</div>
            @endif
        </div>
    </div>

    <hr class="my-8 border-blue-100 dark:border-blue-900">

    <h3 class="text-2xl font-bold text-blue-800 dark:text-blue-200 mb-6">دورات {{ $teacher->name }}</h3>
    
    <div class="grid sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-7">
        @forelse ($courses as $course)
            <article class="rounded-2xl bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 shadow flex flex-col gap-4 p-6 transition hover:shadow-lg">
                <div class="flex items-center gap-3">
                    <img 
                        class="w-16 h-16 rounded-lg object-cover border border-blue-100 dark:border-blue-900 shadow" 
                        src="{{ $course->thumbnail ? Storage::url($course->thumbnail) : 'https://ui-avatars.com/api/?background=98c6fa&color=3150a4&name=' . urlencode($course->title) }}" 
                        alt="{{ $course->title }}"
                    >
                    <div>
                        <h4 class="text-xl text-blue-900 dark:text-blue-100 font-bold">{{ $course->title }}</h4>
                        <p class="text-xs text-blue-400 dark:text-blue-400 mt-1">
                            مستوى {{ $course->level ?: 'عام' }} • {{ strtoupper($course->language) }}
                        </p>
                    </div>
                </div>
                <div class="flex-1 flex flex-col justify-between">
                    <p class="text-blue-700 dark:text-blue-400 text-sm mt-2">
                        {{$course->lessons ? $course->lessons->count() : '0'}} دروس
                    </p>
                </div>
                <a href="{{ route('courses.show', $course->id) }}"
                   class="mt-3 inline-flex w-full items-center justify-center gap-2 text-sm font-semibold px-5 py-2 rounded-full bg-gradient-to-l from-blue-100 to-blue-200 dark:from-blue-800 dark:to-blue-700 text-blue-900 dark:text-blue-100 shadow-sm hover:from-blue-200 hover:to-blue-400 dark:hover:from-blue-700 dark:hover:to-blue-900 transition">
                    عرض التفاصيل
                </a>
            </article>
        @empty
            <p class="text-blue-400 dark:text-blue-500 col-span-full text-center py-12">
                لا توجد دورات لهذا المعلم حالياً.
            </p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $courses->links() }}
    </div>
</div>
@endsection
