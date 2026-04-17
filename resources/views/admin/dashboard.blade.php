@php
    $aiLabels ??= [
        'summarize' => 'تلخيص ذكي',
        'generate_questions' => 'توليد أسئلة',
        'grade_assignment' => 'تقييم واجب',
        'transcribe' => 'تفريغ صوتي',
    ];

    $statusLabels ??= [
        'pending' => 'بانتظار التنفيذ',
        'processing' => 'قيد المعالجة',
        'done' => 'اكتمل',
        'failed' => 'فشل',
    ];
@endphp

@extends('admin.layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="rounded-3xl bg-white/5 border border-white/10 p-5">
            <p class="text-sm text-slate-400">الدورات المنشورة</p>
            <p class="text-4xl font-semibold text-white mt-2">{{ number_format($stats['courses']) }}</p>
            <p class="text-xs text-emerald-300 mt-3">+2 دورات خلال هذا الأسبوع</p>
        </div>

        <div class="rounded-3xl bg-white/5 border border-white/10 p-5">
            <p class="text-sm text-slate-400">إجمالي الطلاب</p>
            <p class="text-4xl font-semibold text-white mt-2">{{ number_format($stats['students']) }}</p>
            <p class="text-xs text-slate-400 mt-3">يشمل الطلاب المسجلين حديثاً</p>
        </div>
         
         
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mt-6">
         
        <div class="rounded-3xl bg-white/5 border border-white/10 p-6 flex flex-col gap-4">
             
            <div class="space-y-3">
                <p class="text-white font-semibold">أحدث المعلمين</p>
                @forelse ($latestTeachers as $teacher)
                    <div class="border border-white/10 rounded-2xl px-4 py-3">
                        <p class="text-white">{{ $teacher->name }}</p>
                        <p class="text-xs text-slate-400">{{ $teacher->email }}</p>
                    </div>
                @empty
                    <p class="text-slate-400 text-sm">لا يوجد معلمون جدد.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
