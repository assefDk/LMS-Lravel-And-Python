@extends('admin.layouts.app')

@section('content')
    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl text-white">إدارة المعلمين</h2>
                <p class="text-xs text-slate-400">عرض وتحرير حسابات المعلمين</p>
            </div>
            <a href="{{ route('admin.teachers.create') }}" class="px-4 py-2 rounded-full bg-accent text-white text-sm">إضافة معلم</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-200">
                <thead>
                    <tr class="text-slate-400 text-xs tracking-wide uppercase">
                        <th class="pb-3 text-right">#</th>
                        <th class="pb-3 text-right">الاسم</th>
                        <th class="pb-3 text-right">البريد الإلكتروني</th>
                        <th class="pb-3 text-right">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($users as $user)
                        <tr>
                            <td class="py-3">{{ $loop->iteration }}</td>
                            <td class="py-3 font-semibold text-white">{{ $user->name }}</td>
                            <td class="py-3 text-slate-400">{{ $user->email }}</td>
                            <td class="py-3 space-x-2 space-x-reverse">
                                <a href="{{ route('admin.teachers.edit', $user->id) }}" class="inline-flex items-center px-3 py-1 rounded-full bg-white/10 text-xs text-white hover:bg-white/20 transition">تعديل</a>
                                <form action="{{ route('admin.teachers.destroy', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('هل أنت متأكد؟')" class="inline-flex items-center px-3 py-1 rounded-full bg-rose-500/20 text-rose-200 text-xs hover:bg-rose-500/30 transition">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection




