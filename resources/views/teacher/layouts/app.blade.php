<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'مساحة المعلم')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Bhaijaan+2:wght@500;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        teacher: '#14b8a6',
                        panel: '#0f172a',
                    },
                    fontFamily: {
                        arabic: ['"Baloo Bhaijaan 2"', 'Tajawal', 'sans-serif'],
                    },
                },
            },
        };
    </script>

    <style>
        body {
            font-family: 'Baloo Bhaijaan 2', 'Tajawal', sans-serif;
            background: #010b19;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-slate-950 text-slate-100">
    <div class="min-h-screen flex">

        <!-- الشريط الجانبي -->
        <aside class="w-72 bg-slate-900/80 border-l border-white/5 flex flex-col">
            <div class="px-6 py-6 border-b border-white/5">
                <p class="text-xs text-slate-400 mb-1">منطقة المعلم</p>
                <h1 class="text-2xl font-bold text-white">{{ config('app.name', 'LMS.AI') }}</h1>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 text-sm">

                <!-- لوحة التحكم -->
                <a href="{{ route('teacher.dashboard') }}"
                   class="block px-4 py-3 rounded-2xl font-medium transition
                   {{ request()->routeIs('teacher.dashboard') ? 'bg-teacher text-white' : 'text-slate-300 hover:bg-white/5' }}">
                    لوحة التحكم
                </a>


                <!-- لوحة التحكم -->
                <a href="{{ route('teacher.student.enrollments') }}"
                   class="block px-4 py-3 rounded-2xl font-medium transition
                   {{ request()->routeIs('teacher.student.enrollments') ? 'bg-teacher text-white' : 'text-slate-300 hover:bg-white/5' }}">
                    الطلاب
                </a>


                <a href="{{ route('teacher.quizzes.correction') }}"
                   class="block px-4 py-3 rounded-2xl font-medium transition
                   {{ request()->routeIs('teacher.quizzes.correction') ? 'bg-teacher text-white' : 'text-slate-300 hover:bg-white/5' }}">
                    تصحيح الاختبارات 
                </a>

                <!-- الدورات (زر مع فتح عند الضغط) -->
                <div class="relative flex items-center justify-between">
                    <!-- زر الدورات (يأخذك للرابط) -->
                    <a href="{{ route('teacher.courses.index') }}"
                    class="block px-4 py-3 rounded-2xl font-medium w-full text-right
                    {{ request()->routeIs('teacher.courses.*') ? 'bg-teacher text-white' : 'text-slate-300 hover:bg-white/5' }}">
                        الدورات
                    </a>

                    <!-- السهم (يفتح/يغلق القائمة) -->
                    <button id="coursesArrow"
                            class="px-2 text-slate-300 hover:text-white focus:outline-none">
                        ▼
                    </button>
                </div>

                <!-- القائمة المنسدلة -->
                <div id="coursesMenu"
                    class="ml-4 mt-1 space-y-1
                    {{ (
                        request()->routeIs('teacher.courses.*') ||
                        request()->routeIs('teacher.lessons.*') ||
                        request()->routeIs('teacher.quizzes.*') ||
                        request()->routeIs('teacher.quiz_questions.*')
                     ) ? '' : 'hidden' }}">
                    @php
                        $teacherCourses = \App\Models\Course::where('teacher_id', auth()->id())->get();
                        $selectedCourse = get_selected_course_id();
                    @endphp

                    @foreach($teacherCourses as $course)
                        <a href="{{ route('teacher.lessons.index', $course->id) }}"
                        class="block px-4 py-2 rounded-xl
                        {{ $selectedCourse == $course->id ? 'bg-white/10 text-white font-bold' : 'text-slate-300 hover:bg-white/5' }}">
                            {{ $course->title }}
                        </a>
                    @endforeach
                </div>
                

                


                 
            </nav>

            <!-- تسجيل الخروج -->
            <div class="px-6 py-5 border-t border-white/5 text-sm text-slate-400">
                <form action="{{ route('logout') }}" method="POST" class="space-y-2">
                    @csrf
                    <button class="w-full rounded-2xl bg-white/10 py-2 text-white hover:bg-white/20 transition">
                        تسجيل الخروج
                    </button>
                </form>
            </div>
        </aside>

        <!-- المحتوى -->
        <div class="flex-1 flex flex-col">
            <header class="border-b border-white/5 px-8 py-5 flex justify-between items-center bg-slate-900/60 backdrop-blur">
                <div>
                    <p class="text-xs text-slate-400">مرحباً، {{ auth()->user()->name ?? 'معلم' }}</p>
                    <h2 class="text-xl font-semibold text-white">@yield('title', 'لوحة المعلم')</h2>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="text-slate-400">{{ now()->translatedFormat('d F') }}</span>
                </div>
            </header>

            <main class="flex-1 p-8 space-y-6">
                @include('layouts.message')
                @yield('content')
            </main>
        </div>
    </div>

    <!-- فتح القائمة عند الضغط -->
    <script>
        const arrow = document.getElementById('coursesArrow');
        const menu = document.getElementById('coursesMenu');

        arrow.addEventListener('click', (e) => {
            e.preventDefault();
            menu.classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>
