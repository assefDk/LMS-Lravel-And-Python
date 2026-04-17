@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center relative bg-gradient-to-tr from-[#456dae] to-[#8ec5fc] dark:from-[#0e1a2e] dark:to-[#16243a] transition-colors">

        <!-- خلفية جمالية -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-0">
            <img src="https://svgshare.com/i/14hP.svg" alt="" class="w-64 h-64 opacity-10 blur-xl dark:opacity-20" style="mix-blend-mode: lighten;">
        </div>

        <!-- بطاقة التسجيل -->
        <main class="relative z-10 w-full max-w-lg bg-white/90 dark:bg-[#18263b]/90 rounded-3xl shadow-2xl backdrop-blur-lg px-8 py-12 flex flex-col items-center">
            <div class="w-20 h-20 rounded-full shadow-lg bg-[#f8fafd] dark:bg-[#28395e] flex items-center justify-center mb-6 border-2 border-[#a9bdeb] relative z-20">
                <svg class="w-12 h-12 text-[#456dae] dark:text-[#80b4fc]" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="8" r="4" fill="currentColor" />
                    <ellipse cx="12" cy="18" rx="7" ry="4" fill="currentColor" opacity=".25"/>
                </svg>
            </div>

            <h2 class="text-3xl font-black text-[#0e387a] dark:text-[#fee3b3] mb-2 tracking-tight text-center">إنشاء حساب جديد</h2>
            <p class="mb-6 text-[#4872b2] dark:text-[#e5edfb] text-center text-base">املأ البيانات للتسجيل في <span class="font-bold text-[#3187d0] dark:text-[#ffe38b]">LMS.AI</span></p>

          

            <form method="POST" action="{{ route('register.attempt') }}" class="w-full space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-[#0e387a] dark:text-[#fee3b3] mb-1">الاسم الكامل</label>
                    <input 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        placeholder="أدخل اسمك الكامل"
                        class="w-full p-3 rounded-lg border 
                            {{ $errors->has('name') ? 'border-red-500 dark:border-red-400' : 'border-[#b0c3e9] dark:border-[#5173a7]' }}
                            bg-[#f5fafd] dark:bg-[#232f43]
                            text-[#183664] dark:text-white
                            focus:outline-none focus:ring-2 
                            {{ $errors->has('name') ? 'focus:ring-red-500 dark:focus:ring-red-400' : 'focus:ring-[#0e387a] dark:focus:ring-[#fee3b3]' }}
                            transition
                            placeholder:text-[#9ba9c5] dark:placeholder:text-[#78a0d2]">
                    @if($errors->has('name'))
                        <div class="mt-2 text-sm text-red-600 dark:text-red-300">
                            {{ $errors->first('name') }}
                        </div>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#0e387a] dark:text-[#fee3b3] mb-1">البريد الإلكتروني</label>
                    <input 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="you@email.com"
                        class="w-full p-3 rounded-lg border 
                            {{ $errors->has('email') ? 'border-red-500 dark:border-red-400' : 'border-[#b0c3e9] dark:border-[#5173a7]' }} 
                            bg-[#f5fafd] dark:bg-[#232f43] 
                            text-[#183664] dark:text-white 
                            focus:outline-none focus:ring-2 
                            {{ $errors->has('email') ? 'focus:ring-red-500 dark:focus:ring-red-400' : 'focus:ring-[#0e387a] dark:focus:ring-[#fee3b3]' }} 
                            transition 
                            placeholder:text-[#9ba9c5] dark:placeholder:text-[#78a0d2]">
                    @if($errors->has('email'))
                        <div class="mt-2 text-sm text-red-600 dark:text-red-300">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#0e387a] dark:text-[#fee3b3] mb-1">كلمة المرور</label>
                    <input 
                        type="password" 
                        name="password" 
                        placeholder="••••••••"
                        class="w-full p-3 rounded-lg border 
                            {{ $errors->has('password') ? 'border-red-500 dark:border-red-400' : 'border-[#b0c3e9] dark:border-[#5173a7]' }}
                            bg-[#f5fafd] dark:bg-[#232f43] 
                            text-[#183664] dark:text-white 
                            focus:outline-none focus:ring-2 
                            {{ $errors->has('password') ? 'focus:ring-red-500 dark:focus:ring-red-400' : 'focus:ring-[#0e387a] dark:focus:ring-[#fee3b3]' }} 
                            transition 
                            placeholder:text-[#9ba9c5] dark:placeholder:text-[#78a0d2]">
                    @if($errors->has('password'))
                        <div class="mt-2 text-sm text-red-600 dark:text-red-300">
                            {{ $errors->first('password') }}
                        </div>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#0e387a] dark:text-[#fee3b3] mb-1">تأكيد كلمة المرور</label>
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        placeholder="••••••••"
                        class="w-full p-3 rounded-lg border 
                            {{ $errors->has('password_confirmation') ? 'border-red-500 dark:border-red-400' : 'border-[#b0c3e9] dark:border-[#5173a7]' }}
                            bg-[#f5fafd] dark:bg-[#232f43] 
                            text-[#183664] dark:text-white 
                            focus:outline-none focus:ring-2 
                            {{ $errors->has('password_confirmation') ? 'focus:ring-red-500 dark:focus:ring-red-400' : 'focus:ring-[#0e387a] dark:focus:ring-[#fee3b3]' }} 
                            transition 
                            placeholder:text-[#9ba9c5] dark:placeholder:text-[#78a0d2]">
                    @if($errors->has('password_confirmation'))
                        <div class="mt-2 text-sm text-red-600 dark:text-red-300">
                            {{ $errors->first('password_confirmation') }}
                        </div>
                    @endif
                </div>
                <button type="submit"
                    class="w-full flex justify-center items-center gap-2 bg-gradient-to-l from-[#0e387a] to-[#6ea5ff] hover:from-[#184187] hover:to-[#90c1ff] text-white font-extrabold py-3 rounded-xl shadow-md transition text-lg hover:scale-[1.01] focus:outline-none focus:ring-2 focus:ring-[#3187d0]">
                    <svg viewBox="0 0 24 24" class="w-5 h-5 ml-2" fill="none"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    إنشاء الحساب
                </button>
            </form>

            <div class="flex items-center justify-center my-6 w-full">
                <hr class="flex-grow border-[#e3e8f0] dark:border-[#4a5a74] border-t" />
                <span class="mx-3 text-[#8da2ce] dark:text-[#e5edfb] text-sm">أو</span>
                <hr class="flex-grow border-[#e3e8f0] dark:border-[#4a5a74] border-t" />
            </div>
            <div class="w-full flex flex-col gap-2 mb-3">
                <a href="{{ route('login') }}"
                class="w-full flex items-center justify-center gap-2 border border-[#b2bedf] dark:border-[#38568c] rounded-xl px-4 py-2 text-[#4268b6] dark:text-[#fee3b3] bg-[#f6fafd] dark:bg-[#22325a] font-bold text-base hover:bg-[#e5f0fc] hover:dark:bg-[#34476a] transition">
                    لديك حساب؟ تسجيل الدخول
                </a>
            </div>
        </main>

    </div>
@endsection
