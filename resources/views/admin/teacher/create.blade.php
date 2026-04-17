@extends('admin.layouts.app')

@section('content')
    <div class="rounded-3xl bg-white/5 border border-white/10 p-6">
        <h2 class="text-xl text-white mb-4">إضافة معلم جديد</h2>
        <form action="{{ route('admin.teachers.store') }}" method="POST" class="grid md:grid-cols-2 gap-4">
            @csrf
            <div class="space-y-2">
                <label class="text-sm text-slate-300">الاسم الكامل</label>
                <input type="text" name="name" value="{{ old('name') }}" class="rounded-2xl bg-white/10 border border-white/10 text-white px-4 py-3 focus:border-accent focus:outline-none">
                @error('name') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}" class="rounded-2xl bg-white/10 border border-white/10 text-white px-4 py-3 focus:border-accent focus:outline-none">
                @error('email') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">كلمة المرور</label>
                <input type="password" name="password" class="rounded-2xl bg-white/10 border border-white/10 text-white px-4 py-3 focus:border-accent focus:outline-none">
                @error('password') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm text-slate-300">تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation" class="rounded-2xl bg-white/10 border border-white/10 text-white px-4 py-3 focus:border-accent focus:outline-none">
                @error('password_confirmation') <p class="text-rose-300 text-xs">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <button class="w-full rounded-2xl bg-accent text-white py-3 text-lg">حفظ المعلم</button>
            </div>
        </form>
    </div>
@endsection




