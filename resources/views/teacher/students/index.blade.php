@extends('teacher.layouts.app')

@section('content')
    <div class="rounded-3xl bg-white/5 border border-white/10 p-6 space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white">
                    قائمة الطلاب
                </h2>
                <p class="text-slate-400 text-sm mt-1">
                    الطلاب المشتركين في دوراتك
                </p>
            </div>

          
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-400 text-sm">إجمالي الطلاب</p>
                        <p class="text-2xl font-bold text-white mt-1">{{ $students->count() }}</p>
                    </div>
                    <div class="p-3 rounded-full bg-blue-500/20">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.67 3.136a5.001 5.001 0 00-9.339-2.117L12 11"></path>
                        </svg>
                    </div>
                </div>
            </div>

            @if($mostPopularCourse)
                <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm">الدورة الاكثر اشتراك </p>
                            <p class="text-lg font-bold text-white mt-1">{{ $mostPopularCourse->title }}</p>
                            <p class="text-slate-400 text-xs mt-1">عدد الطلاب المشتركين: <span class="font-bold text-white">{{ $mostPopularCourse->enrollments_count }}</span></p>
                        </div>
                        <div class="p-3 rounded-full bg-green-500/20">
                            <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 7v-7" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endif
             
 
        </div>

        <!-- Students Table -->
        <div class="overflow-x-auto rounded-xl border border-white/10">
            <table class="min-w-full text-sm text-slate-200">
                <thead class="bg-white/5">
                <tr class="text-slate-400 text-xs uppercase">
                    <th class="py-4 pr-6 text-right">#</th>
                    <th class="py-4 pr-6 text-right">الطالب</th>
                    <th class="py-4 pr-6 text-right">البريد الإلكتروني</th>
                    <th class="py-4 pr-6 text-right">الدورات</th>
                    <th class="py-4 pr-6 text-right">تاريخ التسجيل</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-white/5">
                @forelse($students as $student)
                    <tr class="hover:bg-white/5 transition">
                        <td class="py-4 pr-6">
                            <div class="text-slate-300">{{ $loop->iteration }}</div>
                        </td>

                        <td class="py-4 pr-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold">
                                    {{ substr($student->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-white font-medium">{{ $student->name }}</div>
                                    <div class="text-slate-400 text-xs">{{ '@' . Str::slug($student->name) }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="py-4 pr-6">
                            <div class="text-slate-300">{{ $student->email }}</div>
                        </td>

                        <td class="py-4 pr-6">
                            <div class="flex flex-wrap gap-2">
                                @foreach($student->enrollments->take(3) as $enrollment)
                                    <span class="px-3 py-1 rounded-full bg-white/10 text-xs text-white">
                                        {{ $enrollment->course->title }}
                                    </span>
                                @endforeach
                                @if($student->enrollments->count() > 3)
                                    <span class="px-3 py-1 rounded-full bg-slate-700/50 text-xs text-slate-300">
                                        +{{ $student->enrollments->count() - 3 }} أكثر
                                    </span>
                                @endif
                            </div>
                        </td>

                        <td class="py-4 pr-6">
                            <div class="text-slate-400 text-sm">
                                {{ $student->enrollments->first()->created_at->diffForHumans() ?? 'غير متوفر' }}
                            </div>
                        </td>

                         
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-500">
                                <svg class="w-16 h-16 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                                <p class="text-lg">لا يوجد طلاب مسجلين بعد</p>
                                <p class="text-sm mt-1">سيظهر الطلاب هنا عند اشتراكهم في دوراتك</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($students->hasPages())
            <div class="flex justify-center">
                {{ $students->links() }}
            </div>
        @endif
    </div>

    <!-- Message Modal -->
    <div
        id="messageModal"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50"
    >
        <div class="bg-slate-900 rounded-2xl p-6 w-full max-w-md border border-white/10">
            <h3 class="text-lg text-white mb-2">
                إرسال رسالة للطالب
            </h3>

            <p class="text-slate-400 text-sm mb-4">
                إرسال رسالة للطالب:
                <span id="studentName" class="text-white font-medium"></span>
            </p>

            <form id="messageForm" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm text-slate-300 mb-2">الموضوع</label>
                        <input
                            type="text"
                            name="subject"
                            class="w-full px-4 py-2 rounded-lg bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition"
                            placeholder="موضوع الرسالة"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">الرسالة</label>
                        <textarea
                            name="message"
                            rows="4"
                            class="w-full px-4 py-2 rounded-lg bg-white/5 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition"
                            placeholder="اكتب رسالتك هنا..."
                            required></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <button
                        type="button"
                        onclick="closeMessageModal()"
                        class="px-4 py-2 rounded-full bg-white/10 text-white text-sm hover:bg-white/20 transition">
                        إلغاء
                    </button>

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-full bg-blue-600 text-white text-sm hover:bg-blue-500 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        إرسال
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentStudentId = null;

        function openMessageModal(id, name) {
            currentStudentId = id;
            document.getElementById('studentName').textContent = name;
            document.getElementById('messageForm').action = `/teacher/students/${id}/message`;
            document.getElementById('messageModal').classList.remove('hidden');
            document.getElementById('messageModal').classList.add('flex');
        }

        function closeMessageModal() {
            document.getElementById('messageModal').classList.add('hidden');
            document.getElementById('messageModal').classList.remove('flex');
            currentStudentId = null;
        }

        // Close modal when clicking outside
        document.getElementById('messageModal').addEventListener('click', function (e) {
            if (e.target.id === 'messageModal') {
                closeMessageModal();
            }
        });
    </script>

    <style>
        /* Custom scrollbar for table */
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }
        
        .overflow-x-auto::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }
        
        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        
        .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
@endsection