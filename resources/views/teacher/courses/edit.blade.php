@extends('teacher.layouts.app')

@section('content')
    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-4">
        <h2 class="text-xl text-white">تعديل الدورة</h2>
        <form action="{{ route('teacher.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <div class="space-y-2">
                <label class="text-sm text-slate-300">العنوان</label>
                <input type="text" id="title" name="title" value="{{ old('title', $course->title) }}" class="rounded-2xl bg-white/10 border border-white/10 text-white px-4 py-3">
                @error('title') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            {{-- حقل السلاج مخفي --}}
            <input type="hidden" id="slug" name="slug" value="{{ old('slug', $course->slug) }}">
            
            <div class="space-y-2">
                <label class="text-sm text-slate-300">الحالة</label>
                <select name="status" class="rounded-2xl bg-white/10 border border-white/10 text-white px-4 py-3">
                    @php
                        $statusOptions = [
                            'draft' => 'مسودة',
                            'published' => 'منشورة',
                            'archived' => 'مؤرشفة'
                        ];
                    @endphp
                    @foreach($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $course->status) === $value) style="color: black;">{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">اللغة</label>
                <input type="text" name="language" value="{{ old('language', $course->language) }}" class="rounded-2xl bg-white/10 border border-white/10 text-white px-4 py-3">
                @error('language') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">المستوى</label>
                <input type="text" name="level" value="{{ old('level', $course->level) }}" class="rounded-2xl bg-white/10 border border-white/10 text-white px-4 py-3">
                @error('level') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">صورة مصغرة</label>
                <input type="file" name="thumbnail" class="block text-sm text-slate-300">
                @error('thumbnail') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">فيديو ترويجي</label>
                <input type="file" name="promo_video" class="block text-sm text-slate-300">
                @error('promo_video') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="flex items-center text-sm text-slate-300 gap-2">
                    <input type="checkbox" name="delete_thumbnail" value="1" class="rounded border-white/30">
                    إزالة الصورة الحالية
                </label>
            </div>
            <div class="md:col-span-2">
                <button class="w-full rounded-2xl bg-teacher text-white py-3 text-lg">تحديث الدورة</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('title')?.addEventListener('change', function(){
        fetch('{{ route('teacher.slug') }}?title=' + encodeURIComponent(this.value))
            .then(resp => resp.json())
            .then(data => {
                if (data.status) document.getElementById('slug').value = data.slug;
            });
    });
</script>
@endpush
