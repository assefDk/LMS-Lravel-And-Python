@extends('teacher.layouts.app')

@section('title', 'لوحة المعلم')

@section('content')
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-3xl bg-white/5 border border-white/10 p-5">
            <p class="text-sm text-slate-400">عدد الكورسات</p>
            <p class="text-3xl font-semibold text-white mt-2">{{ $stats['courses'] }}</p>
        </div>
        <div class="rounded-3xl bg-white/5 border border-white/10 p-5">
            <p class="text-sm text-slate-400">عدد الدروس </p>
            <p class="text-3xl font-semibold text-white mt-2">{{ $stats['lessons'] }}</p>
        </div>
         
       
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mt-6">
        <div class="lg:col-span-2 rounded-3xl bg-white/5 border border-white/10 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-xl text-white">الدورات</h3>
                <a href="{{ route('teacher.courses.create') }}" class="text-sm px-4 py-2 rounded-full bg-white/10 text-white hover:bg-white/20 transition">إنشاء دورة</a>
            </div>
            <div class="overflow-x-auto rounded-2xl shadow-lg mt-2">
                <table class="min-w-full text-sm text-slate-300 bg-slate-900/60 rounded-2xl overflow-hidden">
                    <thead>
                        <tr>
                            <th class="pb-4 px-5 text-right text-xs font-semibold text-slate-400 uppercase tracking-wide">العنوان</th>
                            <th class="pb-4 px-5 text-right text-xs font-semibold text-slate-400 uppercase tracking-wide">الحالة</th>
                            <th class="pb-4 px-5 text-right text-xs font-semibold text-slate-400 uppercase tracking-wide">الدروس</th>
                            <th class="pb-4 px-3 text-xs"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/60">
                        @php
                            $statusLabels = [
                                'draft' => 'مسودة',
                                'published' => 'منشور',
                                'archived' => 'مؤرشف',
                            ];
                        @endphp
                        @forelse ($courses as $course)
                            <tr class="hover:bg-slate-800/80 transition group">
                                <td class="py-4 px-5 text-white font-bold flex items-center gap-2">
                                    <span class="inline-block w-2 h-2 rounded-full bg-teacher opacity-80"></span>
                                    {{ $course->title }}
                                </td>
                                <td class="py-4 px-5">
                                    @php
                                        $statusColors = [
                                            'draft' => 'bg-orange-400/20 text-orange-400',
                                            'published' => 'bg-green-500/20 text-green-400',
                                            'archived' => 'bg-slate-500/20 text-slate-400',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$course->status] ?? 'bg-white/10 text-white' }}">
                                        {{ $statusLabels[$course->status] ?? $course->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 font-semibold text-white/90">{{ $course->lessons_count }}</td>
                                <td class="py-4 px-3 text-left">
                                    <a href="{{ route('teacher.lessons.index', $course->id) }}" class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-white/5 hover:bg-white/10 text-xs text-teacher font-bold transition">
                                        الدروس
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 16 16"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.5 8h9M8.5 4l4 4-4 4"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400 text-base font-bold">لا توجد دورات.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
@endsection
