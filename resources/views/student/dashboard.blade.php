@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-12">
    <header class="mb-10 text-center">
        <h1 class="text-3xl md:text-4xl font-extrabold text-blue-900 dark:text-white mb-3">
            مرحباً <span class="text-brand-400">{{ $user->name }}</span>
        </h1>
        
        @if (session('info'))
            <div class="max-w-lg mx-auto mb-5">
                <div class="bg-blue-100 text-blue-900 dark:bg-blue-900 dark:text-blue-100 border border-blue-300 dark:border-blue-700 px-6 py-3 rounded-xl shadow text-base font-semibold flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 text-brand-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m.293-4.707a1 1 0 011.414 0l6 6a1 1 0 01-1.414 1.414l-6-6a1 1 0 010-1.414z"/>
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                    </svg>
                    <span>{{ session('info') }}</span>
                </div>
            </div>
        @endif
    </header>

    @if($quizAttempts->isEmpty())
        <div class="flex flex-col justify-center items-center py-24">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-24 h-24 text-slate-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 018 0v2M9 12h.01M15 12h.01M12 12v2m0 8a10 10 0 110-20 10 10 0 010 20z" />
            </svg>
            <div class="text-slate-400 text-lg font-semibold">لا توجد اختبارات منتهية بعد.</div>
        </div>
    @else
        <section class="bg-white/10 dark:bg-slate-900 rounded-2xl shadow-lg border border-blue-200 dark:border-blue-800 px-6 py-7 mb-8">
            <h2 class="text-2xl font-bold text-blue-800 dark:text-blue-100 mb-7 text-center">جميع الاخبارات التي قدمتها </h2>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="text-center bg-blue-50 dark:bg-slate-800">
                            <th class="px-6 py-4 text-blue-800 dark:text-blue-200 font-bold text-sm rounded-tr-2xl">الاختبار</th>
                            <th class="px-6 py-4 text-blue-800 dark:text-blue-200 font-bold text-sm">الدرجة</th>
                            <th class="px-6 py-4 text-blue-800 dark:text-blue-200 font-bold text-sm">تاريخ التقديم</th>
                            <th class="px-6 py-4 text-blue-800 dark:text-blue-200 font-bold text-sm rounded-tl-2xl">تفاصيل</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($quizAttempts as $attempt)
                        <tr class="odd:bg-white/20 even:bg-white/5 dark:odd:bg-slate-900 dark:even:bg-slate-800 border-b border-blue-100 dark:border-blue-900 hover:bg-blue-100/50 dark:hover:bg-blue-900/50 transition">
                            <td class="px-6 py-3 font-semibold text-blue-950 dark:text-blue-100 text-right">
                                {{ $attempt->quiz->title ?? '---' }}
                            </td>
                            <td class="px-6 py-3 font-bold text-lg text-center text-brand-500">
                                @if($attempt->is_submitted)
                                    {{ $attempt->score }}
                                @else
                                    <span class="text-slate-400 text-sm">--</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-sm text-center text-blue-700 dark:text-blue-200">
                                {{ optional($attempt->submitted_at)->format('Y-m-d H:i') ?? '-' }}
                            </td>
                            <td class="px-6 py-3 text-center">
                                @if($attempt->is_submitted)
                                    <a href="{{ route('quizzes.result', [$attempt->quiz_id, $attempt->id]) }}"
                                        class="inline-block w-40 text-center px-5 py-2 rounded-full bg-gradient-to-l from-brand-400 to-brand-700 text-white font-semibold shadow hover:from-brand-500 hover:to-brand-800 transition text-sm">
                                        تفاصيل الاختبار
                                    </a>
                                @else
                                    <span class="inline-block w-40 text-center px-5 py-2 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-semibold shadow text-sm">
                                        لم يتم التصحيح بعد
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
@endsection
