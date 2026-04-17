@extends('teacher.layouts.app')

@section('content')
    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl text-white">
                الأسئلة - {{ $quiz->title ?? 'بدون عنوان' }}
            </h2>

            <div class="flex items-center gap-2">
                <a href="{{ route('teacher.quiz_questions.create', $quiz->id) }}"
                   class="px-4 py-2 rounded-full bg-teacher text-white text-sm">
                    إنشاء سؤال
                </a>

                <a href="{{ route('teacher.quiz_questions.create_ai', $quiz->id) }}"
                   class="px-4 py-2 rounded-full bg-blue-700/80 hover:bg-blue-600 text-white text-sm transition">
                    إنشاء سؤال بالذكاء الاصطناعي
                </a>

                <a href="{{ url()->previous() }}"
                   class="px-4 py-2 rounded-full bg-slate-600 hover:bg-slate-500 text-white text-sm transition">
                    رجوع
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-200 text-center">
                <thead>
                <tr class="text-slate-400 text-xs uppercase">
                    <th class="pb-3">#</th>
                    <th class="pb-3">نص السؤال</th>
                    <th class="pb-3">الإجابة</th>
                    <th class="pb-3">النقاط</th>
                    <th class="pb-3">إجراءات</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-white/5">
                @forelse($questions as $index => $question)
                    <tr>
                        <td class="py-3">{{ $index + 1 }}</td>

                        <td class="py-3 text-white max-w-[350px]">
                            {{ \Illuminate\Support\Str::limit($question->question_text, 120) }}
                        </td>

                        <td class="py-3 text-green-300 text-sm">
                            @if($question->type === 'mcq' && $question->choices_json && $question->answer_key_json)
                                @foreach($question->answer_key_json as $key)
                                    <span class="inline-block mb-1 px-2 py-1 rounded bg-green-500/20 text-green-200">
                                        ✔ {{ $question->choices_json[$key] ?? '' }}
                                    </span>
                                @endforeach
                            @elseif($question->type === 'text')
                                <span class="italic text-slate-400">الجواب نص</span>
                            @else
                                <span class="text-slate-500">—</span>
                            @endif
                        </td>

                        <td class="py-3">
                            {{ $question->points ?? 1 }}
                        </td>

                        <td class="py-3 space-x-2 space-x-reverse">
                            <a href="{{ route('teacher.quiz_questions.edit', [$quiz->id, $question->id]) }}"
                               class="inline-flex px-3 py-1 rounded-full bg-yellow-500/20 text-xs text-yellow-200">
                                تعديل
                            </a>

                            <button
                                type="button"
                                onclick="openDeleteModal({{ $question->id }})"
                                class="inline-flex px-3 py-1 rounded-full bg-rose-500/20 text-rose-200 text-xs hover:bg-rose-500/30 transition">
                                حذف
                            </button>

                            <form
                                id="delete-form-{{ $question->id }}"
                                action="{{ route('teacher.quiz_questions.destroy', [$quiz->id, $question->id]) }}"
                                method="POST"
                                class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-3 text-center text-slate-500">
                            لا توجد أسئلة حتى الآن.
                        </td>
                    </tr>
                @endforelse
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
                هل أنت متأكد من حذف هذا السؤال؟
                <br>
                <span class="text-rose-400">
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

        function openDeleteModal(id) {
            deleteFormId = id;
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
