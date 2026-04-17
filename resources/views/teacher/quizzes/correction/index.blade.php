@extends('teacher.layouts.app')

@section('content')
    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl text-white">
                 تصحيح الاختبارات    
            </h2>
            
        </div>

        <div class="overflow-x-auto">
            @if($quizzes->count())
                <table class="min-w-full text-sm text-slate-200">
                    <thead>
                        <tr class="text-slate-400 text-xs uppercase">
                            <th class="pb-3 text-right">#</th>
                            <th class="pb-3 text-right">اسم الطالب</th>
                            <th class="pb-3 text-right">الكورس</th>
                            <th class="pb-3 text-right">اسم الاختبار</th>
                            <th class="pb-3 text-right">وقت إرسال المحاولة</th>
                            <th class="pb-3 text-right">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($quizzes as $attempt)
                            <tr>
                                <td class="py-3">{{ $loop->iteration }}</td>
                                <td class="py-3">{{ $attempt->learner->name ?? 'غير معروف' }}</td>
                                <td class="py-3">{{ $attempt->quiz->lesson->course->title ?? 'غير معروف' }}</td>
                                <td class="py-3">{{ $attempt->quiz->title ?? 'بدون اسم' }}</td>
                                <td class="py-3">
                                    {{ $attempt->submitted_at ? \Carbon\Carbon::parse($attempt->submitted_at)->translatedFormat('Y/m/d - H:i') : '--' }}
                                </td>
                                <td class="py-3">
                                    <a href="{{ route('teacher.quizzes.correction.details', [$attempt->quiz->id, 'attempt' => $attempt->id]) }}"
                                       class="inline-flex px-4 py-1 rounded-full bg-emerald-600/20 text-emerald-200 text-xs font-semibold hover:bg-emerald-600/30 transition">
                                        تصحيح الاختبار
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center text-slate-400 text-base py-6">
                    لا توجد محاولات بحاجة إلى التصحيح اليدوي حالياً.
                </div>
            @endif
        </div>
    </div>
@endsection
