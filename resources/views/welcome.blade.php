@php
    use Illuminate\Support\Facades\Storage;

    

    $statusLabels = [
        'pending' => 'بانتظار التنفيذ',
        'processing' => 'قيد المعالجة',
        'done' => 'اكتمل بنجاح',
        'failed' => 'فشل التنفيذ',
    ];


   
 
     
@endphp

@extends('layouts.app')

@section('content')
   

    {{-- HERO --}}
    <section class="flex flex-col lg:flex-row items-center gap-10 mt-4 max-w-7xl mx-auto">
        <div class="flex-1 relative overflow-hidden rounded-3xl shadow-xl bg-gradient-to-tr from-white via-blue-50 to-blue-200 dark:from-[#19243a] dark:via-[#162033] dark:to-[#13213a] p-12 space-y-7 border-2 border-blue-100 dark:border-blue-950 flex flex-col items-start justify-center">

            <span class="absolute w-52 h-52 bg-blue-200 dark:bg-blue-900 rounded-full blur-2xl opacity-50 -top-16 -right-24"></span>
            <span class="absolute w-40 h-40 bg-emerald-100 dark:bg-emerald-900 rounded-full blur-lg opacity-40 -bottom-8 -left-10"></span>

            <div class="flex items-center gap-3 z-10">
                <span class="inline-flex items-center gap-2 text-xs tracking-widest uppercase text-blue-900 dark:text-blue-100 bg-blue-100 dark:bg-blue-950 px-5 py-1 rounded-full font-semibold shadow">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    منصة عربية مدعومة بالذكاء الاصطناعي
                </span>
            </div>

            <h1 class="z-10 text-4xl sm:text-5xl md:text-6xl leading-tight text-blue-950 dark:text-blue-100 font-black drop-shadow-sm">
                اكتشف التعلم الحديث<br>
                مع مساعد الذكاء الاصطناعي في كل درس وواجب.
            </h1>

            <p class="z-10 text-blue-800 dark:text-blue-300 text-lg max-w-xl">
                <span class="font-bold">LMS.AI</span>
                تجمع بين إدارة المحتوى والذكاء الاصطناعي: ملخصات فورية، أسئلة ذكية، ومتابعة أداء كل الطلاب في مكان واحد.
            </p>

            <div class="z-10 flex flex-wrap items-center gap-4 mt-8">
                <a href="{{ route('register') }}"
                   class="flex items-center gap-2 px-8 py-3 rounded-full bg-gradient-to-l from-blue-600 to-blue-400 hover:from-blue-700 hover:to-blue-500 text-white text-lg font-bold transition transform hover:scale-105 shadow-lg">
                    ابدأ الآن
                </a>
              
            </div>
        </div>
    </section>


    <section class="mt-20 w-full px-10 md:px-20 xl:px-28">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl text-blue-950 dark:text-blue-100 font-bold">تعرف على المدرسين المميزين</h2>
            <a href="{{ route('student.teachers.index') }}"
               class="px-6 py-2 rounded-full bg-gradient-to-l from-blue-100 to-blue-300 dark:from-blue-800 dark:to-blue-700 text-blue-800 dark:text-blue-50 text-base font-semibold shadow hover:from-blue-200 hover:to-blue-400 dark:hover:from-blue-700 dark:hover:to-blue-900 transition">
                عرض جميع المدرسين
            </a>
        </div>
        
        <div class="grid gap-8 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 mt-8">
            @foreach($teachers as $teacher)
                <div class="flex flex-col items-center bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 rounded-3xl shadow-lg hover:shadow-xl transition-all p-8 text-center">
                    <div class="mb-4">
                        <img 
                            class="w-24 h-24 rounded-full object-cover border-4 border-blue-100 dark:border-blue-800 shadow-md"
                            src="{{ $teacher->profile && $teacher->profile->avatar ? Storage::url($teacher->profile->avatar) : 'https://ui-avatars.com/api/?background=98c6fa&color=3150a4&name=' . urlencode($teacher->name) }}" 
                            alt="{{ $teacher->name }}"
                        >
                    </div>
                    <h3 class="text-xl font-bold text-blue-900 dark:text-blue-100 mb-2">{{ $teacher->name }}</h3>
                    <div class="mt-3">
                        <a href="{{ route('student.teachers.courses', ['teacherId' => $teacher->id]) }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold px-5 py-2 rounded-full bg-gradient-to-l from-blue-100 to-blue-200 dark:from-blue-800 dark:to-blue-700 text-blue-800 dark:text-blue-100 shadow-sm hover:from-blue-200 hover:to-blue-300 dark:hover:from-blue-700 dark:hover:to-blue-900 transition">
                            عرض جميع الدورات
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

 

    
    {{-- الكورسات --}}
<section class="space-y-6 mt-20 w-full px-10 md:px-20 xl:px-28">
    
    <div class="flex items-center justify-between">
        <h2 class="text-3xl text-blue-950 dark:text-blue-100 font-bold">استكشف الدورات المتاحة</h2>
        <a href="{{ route('courses') }}"
           class="px-6 py-2 rounded-full bg-gradient-to-l from-blue-100 to-blue-300 dark:from-blue-800 dark:to-blue-700 text-blue-800 dark:text-blue-50 text-base font-semibold shadow hover:from-blue-200 hover:to-blue-400 dark:hover:from-blue-700 dark:hover:to-blue-900 transition">
            عرض جميع الدورات
        </a>
    </div>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-7">
        @forelse ($latestCourses as $course)
            <article class="rounded-2xl bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 shadow flex flex-col gap-4 p-6 transition hover:shadow-lg">
                
                <div class="flex items-center gap-3">
                    <img 
                        class="w-16 h-16 rounded-lg object-cover border border-blue-100 dark:border-blue-900 shadow" 
                        src="{{ $course->thumbnail ? Storage::url($course->thumbnail) : 'https://ui-avatars.com/api/?background=98c6fa&color=3150a4&name=' . urlencode($course->title) }}" 
                        alt="course"
                    >
                    <div>
                        <p class="text-xs text-blue-500 dark:text-blue-300 font-medium">
                            {{ $course->teacher?->name ?? 'مدرب غير محدد' }}
                        </p>
                        <h3 class="text-xl text-blue-900 dark:text-blue-100 font-semibold">
                            {{ $course->title }}
                        </h3>
                    </div>
                </div>

                <p class="text-blue-700 dark:text-blue-400 text-sm">
                    مستوى {{ $course->level ?: 'عام' }} • {{ strtoupper($course->language) }} • {{ $course->lessons->count() }} دروس
                </p>

                <div class="flex items-center justify-between mt-auto">
                    
                    <a href="{{ route('courses.show', $course->id) }}" class="px-5 py-2 text-sm rounded-full border border-blue-300 dark:border-blue-700 bg-blue-50 dark:bg-blue-900 text-blue-800 dark:text-blue-200 hover:bg-blue-100 dark:hover:bg-blue-800 transition font-semibold block text-center">
                        تفاصيل الدورة
                    </a>
                </div>

            </article>
        @empty
            <p class="text-blue-400 dark:text-blue-500 col-span-full text-center py-12">
                لا توجد دورات منشورة حالياً.
            </p>
        @endforelse
    </div>

</section>



 


 
@endsection
