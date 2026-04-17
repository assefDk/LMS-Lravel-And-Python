@extends('teacher.layouts.app')

@section('content')
    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-4">
        <div class="flex items-center justify-between mb-2">
            <h2 class="text-xl text-white">تعديل درس</h2>
            <button 
                type="button" 
                onclick="window.history.back()" 
                class="px-4 py-2 rounded-full bg-slate-600 hover:bg-slate-500 text-white text-sm transition"
            >الرجوع</button>
        </div>
        <form action="{{ route('teacher.lessons.update', $lesson->id) }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')

            {{-- إرسال معرف الدورة --}}
            <input type="hidden" name="course_id" value="{{ $lesson->course_id }}">

            <div class="space-y-2">
                <label class="text-sm text-slate-300">العنوان</label>
                <input type="text" id="title" name="title" value="{{ old('title', $lesson->title) }}" class="rounded-2xl bg-white/10 border border-white/10 text-white px-4 py-3">
                @error('title') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-2">
                <label class="text-sm text-slate-300">الترتيب</label>
                <input type="number" name="order" value="{{ old('order', $lesson->position) }}" class="rounded-2xl bg-white/10 border border-white/10 text-white px-4 py-3">
                @error('order') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-2">
                <label class="text-sm text-slate-300">رفع ملف (فيديو/ PDF)</label>
                <input type="file" name="file" class="block text-sm text-slate-300">
                @if($lesson->content_path)
                    <div class="mt-1 text-xs text-slate-400">
                        الملف الحالي: 
                        <a href="{{ asset('storage/' . $lesson->content_path) }}" target="_blank" class="underline text-blue-300">عرض / تحميل</a>
                    </div>
                @endif
                @error('file') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <button class="w-full rounded-2xl bg-teacher text-white py-3 text-lg">تعديل الدرس</button>
            </div>
        </form>
    </div>
@endsection
