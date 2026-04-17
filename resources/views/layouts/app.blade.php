 <!DOCTYPE html>
 <html lang="ar" dir="rtl">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>{{ config('app.name', 'LMS.AI') }}</title>
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Baloo+Bhaijaan+2:wght@500;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
     <script src="https://cdn.tailwindcss.com"></script>
     <script>
         tailwind.config = {
             theme: {
                 extend: {
                     colors: {
                         brand: {
                             50: '#eef2ff',
                             100: '#e0e7ff',
                             400: '#6366f1',
                             500: '#4f46e5',
                             700: '#3730a3',
                         },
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
             background: radial-gradient(circle at top, #1f2937, #0f172a 60%);
             color: #f8fafc;
             min-height: 100vh;
         }

         .glass-pane {
             background: rgba(15, 23, 42, 0.8);
             border: 1px solid rgba(148, 163, 184, 0.15);
             box-shadow: 0 25px 80px rgba(15, 23, 42, 0.4);
             border-radius: 24px;
         }
     </style>
     @stack('styles')
 </head>

 <body class="bg-slate-950">
     <div class="min-h-screen flex flex-col">
         <header class="py-5">
             <div class="container mx-auto px-4">
                 <div class="glass-pane px-6 py-4 flex flex-wrap gap-4 items-center justify-between">
                     <a href="{{ route('home') }}" class="text-2xl font-bold text-white tracking-wide">
                         {{ config('app.name', 'LMS.AI') }}
                     </a>
                     <div class="flex flex-wrap items-center gap-3 text-sm">
                         @auth
                             <a href="{{ route('dashboard') }}"
                                class="px-4 py-2 rounded-full bg-brand-100 text-brand-700 hover:bg-brand-200 transition font-semibold">
                                 الملف الشخصي
                             </a>
                             <span class="text-slate-400">{{ auth()->user()->name }}</span>
                             <form action="{{ route('logout') }}" method="POST" class="inline">
                                 @csrf
                                 <button class="px-4 py-2 rounded-full bg-brand-500 text-white hover:bg-brand-700 transition">تسجيل خروج</button>
                             </form>
                         @else
                             <a href="{{ route('login') }}" class="px-4 py-2 rounded-full bg-white/10 text-white hover:bg-white/20 transition">تسجيل الدخول</a>
                             <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-brand-500 text-white hover:bg-brand-700 transition">إنشاء حساب</a>
                         @endauth
                     </div>
                 </div>
             </div>
         </header>
         @include('layouts.message')
         <main class="flex-1 flex flex-col">
             @yield('content')
         </main>
         <footer class="py-6 text-center text-sm text-slate-400 mt-auto">
             {{ date('Y') }} &copy; منصة التعلم الذكي باستخدام الذكاء الاصطناعي
         </footer>
     </div>
     @stack('scripts')
 </body>

 </html>