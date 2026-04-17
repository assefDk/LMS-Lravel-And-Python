@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4">
    <h2 class="mb-8 text-2xl font-bold text-center text-blue-800 dark:text-blue-100">كل المدرسين</h2>

    {{-- Form search by teacher name --}}
    <form method="GET" action="{{ route('student.teachers.index') }}" class="flex justify-center mb-8">
        <div class="relative w-full max-w-md">
            <input type="text" name="q" class="block w-full py-3 pl-12 pr-5 rounded-full border border-blue-300 dark:border-blue-700 bg-white dark:bg-slate-900 text-blue-900 dark:text-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-400 shadow-sm transition placeholder:text-blue-400 dark:placeholder:text-blue-400" placeholder="ابحث عن مدرس..." value="{{ request('q') }}">
            <button type="submit" class="absolute top-1/2 left-3 -translate-y-1/2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full shadow transition text-sm font-semibold">
                بحث
            </button>
        </div>
    </form>

    <div class="grid gap-8 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 mt-8">
        @forelse($teachers as $teacher)
            <div class="flex flex-col items-center bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 rounded-3xl shadow-lg hover:shadow-xl transition-all p-8 text-center">
                <div class="mb-4">
                    <img 
                        class="w-24 h-24 rounded-full object-cover border-4 border-blue-100 dark:border-blue-800 shadow-md"
                        src="{{ $teacher->profile && $teacher->profile->avatar ? Storage::url($teacher->profile->avatar) : 'https://ui-avatars.com/api/?background=98c6fa&color=3150a4&name=' . urlencode($teacher->name) }}" 
                        alt="{{ $teacher->name }}"
                    >
                </div>
                <h3 class="text-xl font-bold text-blue-900 dark:text-blue-100 mb-2">{{ $teacher->name }}</h3>
                <div class="mt-3">
                    <a href="{{ route('student.teachers.courses', ['teacherId' => $teacher->id]) }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold px-5 py-2 rounded-full bg-gradient-to-l from-blue-100 to-blue-200 dark:from-blue-800 dark:to-blue-700 text-blue-800 dark:text-blue-100 shadow-sm hover:from-blue-200 hover:to-blue-300 dark:hover:from-blue-700 dark:hover:to-blue-900 transition">
                        عرض جميع الدورات
                    </a>
                </div>
            </div>
        @empty
            <p class="text-blue-400 dark:text-blue-500 col-span-full text-center py-12">
                لا يوجد مدرسون حالياً.
            </p>
        @endforelse
    </div>
</div>
@endsection
