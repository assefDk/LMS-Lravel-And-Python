<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\CourseController;
use App\Http\Controllers\Student\QuizAttemptController;
use App\Http\Controllers\Student\QuizController;








Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CourseController::class, 'showAllCourses'])->name('courses');
Route::get('/courses/{course}', [CourseController::class, 'showDetailsCourses'])->name('courses.show');
Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
Route::get('/teachers', [HomeController::class, 'showAllTeachers'])->name('student.teachers.index');
Route::get('/teachers/{teacherId}/courses', [HomeController::class, 'showTeacherCourses'])->name('student.teachers.courses');



// auth
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');





//  Student Routes
Route::middleware(['auth', 'student',])    
    ->group(function () {
        Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');
});


Route::middleware(['check.enroll'])->group(function () {


    Route::get('/courses/{course}/lessons/{lesson}', [CourseController::class, 'showLesson'])->name('courses.lessons.show');

    Route::post('/quizzes/{quiz}/start', [QuizAttemptController::class, 'start'])->name('quizzes.start');
    Route::get('/quizzes/{quiz}/attempts/{attempt}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/attempts/{attempt}/submitAi',[QuizAttemptController::class, 'submitAi'])->name('quizzes.submitAi');
    Route::post('/quizzes/{quiz}/attempts/{attempt}/submit',[QuizAttemptController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{quiz}/attempts/{attempt}/result', [QuizController::class, 'result'])->name('quizzes.result');

});



 





