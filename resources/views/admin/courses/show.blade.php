@extends('admin.layouts.app')

@section('content')
    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-4">
        <h2 class="text-2xl text-white">{{ $course->title }}</h2>
        <div class="grid sm:grid-cols-2 gap-4 text-sm text-slate-300">
            <p><span class="text-slate-500">المدرب:</span> {{ $course->teacher?->name }}</p>
            <p><span class="text-slate-500">اللغة:</span> {{ strtoupper($course->language) }}</p>
            <p><span class="text-slate-500">المستوى:</span> {{ $course->level ?? 'عام' }}</p>
            <p><span class="text-slate-500">الحالة:</span> {{ $course->status }}</p>
            <p><span class="text-slate-500">السعر:</span> {{ $course->price ? number_format($course->price) . ' $' : 'مجاني' }}</p>
        </div>
    </div>
@endsection







