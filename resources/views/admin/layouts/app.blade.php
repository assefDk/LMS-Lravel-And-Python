<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة تحكم الإدارة')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Bhaijaan+2:wght@500;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ocean: '#0f172a',
                        accent: '#0ea5e9',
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
            background: #020617;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-950 text-slate-100">
    <div class="min-h-screen flex">
        <aside class="w-72 bg-slate-900/90 border-l border-white/5 flex flex-col">
            <div class="px-6 py-6 border-b border-white/5">
                <p class="text-xs text-slate-400 mb-1">لوحة الإدارة</p>
                <h1 class="text-2xl font-bold text-white">admin</h1>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-1 text-sm">
                @php
                    $adminNav = [
                        ['label' => 'الرئيسية', 'route' => 'admin.dashboard'],
                        ['label' => 'الدورات', 'route' => 'admin.courses.index'],
                        ['label' => 'المعلمين', 'route' => 'admin.teachers.index'],
                        ['label' => 'الطلاب', 'route' => 'admin.users.index'],
                    ];
                @endphp
                @foreach ($adminNav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-4 py-3 rounded-2xl font-medium transition
                       {{ request()->routeIs($item['route']) ? 'bg-accent text-white' : 'text-slate-300 hover:bg-white/5' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                
            </nav>
            <div class="px-6 py-5 border-t border-white/5 text-sm text-slate-400">
                <form action="{{ route('logout') }}" method="POST" class="space-y-2">
                    @csrf
                    <button class="w-full rounded-2xl bg-white/10 py-2 text-white hover:bg-white/20 transition">تسجيل الخروج</button>
                </form>
            </div>
        </aside>
        <div class="flex-1 flex flex-col">
            <header class="border-b border-white/5 px-8 py-5 flex justify-between items-center bg-slate-900/70 backdrop-blur">
                <div>
                    <p class="text-xs text-slate-400">مرحباً، {{ auth()->user()->name ?? 'مشرف' }}</p>
                    <h2 class="text-xl font-semibold text-white">@yield('title', 'لوحة التحكم')</h2>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="text-slate-400">{{ now()->translatedFormat('l d F Y') }}</span>
                </div>
            </header>
            <main class="flex-1 p-8 space-y-6">
                @include('layouts.message')
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>




