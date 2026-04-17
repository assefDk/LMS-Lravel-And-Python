@extends('admin.layouts.app')

@section('content')
    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl text-white">الدورات</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-200">
                <thead>
                    <tr class="text-slate-400 text-xs uppercase">
                        <th class="pb-3 text-right">#</th>
                        <th class="pb-3 text-right">العنوان</th>
                        <th class="pb-3 text-right">المدرس</th>
                        <th class="pb-3 text-right">الحالة</th>


                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($courses as $course)
                        <tr>
                            <td class="py-3">{{ $loop->iteration }}</td>
                            <td class="py-3 text-white">{{ $course->title }}</td>
                            <td class="py-3 text-slate-400">{{ $course->teacher?->name }}</td>
                            <td class="py-3">
                                @php
                                    $status_ar = [
                                        'draft' => 'مسودة',
                                        'published' => 'منشورة',
                                        'archived' => 'مؤرشفة',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full bg-white/10 text-white text-xs">
                                    {{ $status_ar[$course->status] ?? $course->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
@endsection







