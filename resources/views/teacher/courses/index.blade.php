@extends('teacher.layouts.app')

@section('content')
    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl text-white">دوراتي</h2>
            <a href="{{ route('teacher.courses.create') }}"
               class="px-4 py-2 rounded-full bg-teacher text-white text-sm">
                إنشاء دورة
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-200">
                <thead>
                <tr class="text-slate-400 text-xs uppercase">
                    <th class="pb-3 text-right">#</th>
                    <th class="pb-3 text-right">العنوان</th>
                    <th class="pb-3 text-right">الحالة</th>
                    <th class="pb-3 text-right">عدد الدروس </th>
                    <th class="pb-3 text-right">عدد الطلاب المسجلين </th>
                    <th class="pb-3 text-right">إجراءات</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-white/5">
                @foreach($courses as $course)
                    <tr>
                        <td class="py-3">{{ $loop->iteration }}</td>

                        <td class="py-3 text-white">
                            {{ $course->title }}
                        </td>

                   

                        <td class="py-3">
                            <span class="px-3 py-1 rounded-full bg-white/10 text-white text-xs">
                                @if($course->status === 'published')
                                    منشورة
                                @elseif($course->status === 'archived')
                                    مؤرشفة
                                @else
                                    مسودة
                                @endif
                            </span>
                        </td>

                        <td class="py-3">
                            {{ $course->lessons?->count() }}
                        </td>

                        <td class="py-3">
                            {{ $course->enrollments_count }}
                        </td>

                        <td class="py-3 space-x-2 space-x-reverse">
                            <a href="{{ route('teacher.lessons.index', $course->id) }}"
                               class="inline-flex px-3 py-1 rounded-full bg-blue-600/20 text-xs text-blue-200">
                                إدارة الدروس
                            </a>

                            <a href="{{ route('teacher.courses.edit', $course->id) }}"
                               class="inline-flex px-3 py-1 rounded-full bg-white/10 text-xs text-white">
                                تعديل
                            </a>

                            <button
                                type="button"
                                onclick="openDeleteModal({{ $course->id }}, '{{ $course->title }}')"
                                class="inline-flex px-3 py-1 rounded-full bg-rose-500/20 text-rose-200 text-xs hover:bg-rose-500/30 transition">
                                حذف
                            </button>

                            <form
                                id="delete-form-{{ $course->id }}"
                                action="{{ route('teacher.courses.destroy', $course->id) }}"
                                method="POST"
                                class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Delete Modal -->
    <div
        id="deleteModal"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50"
    >
        <div class="bg-slate-900 rounded-2xl p-6 w-full max-w-md border border-white/10">
            <h3 class="text-lg text-white mb-2">
                تأكيد الحذف
            </h3>

            <p class="text-slate-400 text-sm mb-4">
                هل أنت متأكد من حذف الدورة
                <span id="courseTitle" class="text-white font-medium"></span>؟
                <br>
                <span class="text-rose-400">
                    سيتم حذف جميع الدروس المرتبطة بها.
                    <br>
                    هذا الإجراء لا يمكن التراجع عنه.
                </span>
            </p>

            <div class="flex justify-end gap-2">
                <button
                    onclick="closeDeleteModal()"
                    class="px-4 py-2 rounded-full bg-white/10 text-white text-sm hover:bg-white/20 transition">
                    إلغاء
                </button>

                <button
                    id="confirmDeleteBtn"
                    class="px-4 py-2 rounded-full bg-rose-600 text-white text-sm hover:bg-rose-500 transition">
                    نعم، احذف
                </button>
            </div>
        </div>
    </div>

    <script>
        let deleteFormId = null;

        function openDeleteModal(id, title) {
            deleteFormId = id;
            document.getElementById('courseTitle').textContent = title;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            deleteFormId = null;
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
            if (deleteFormId) {
                document.getElementById('delete-form-' + deleteFormId).submit();
            }
        });
    </script>
@endsection
