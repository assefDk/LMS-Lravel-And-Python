<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Teacher\CourseController;
use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Teacher\LessonController;
use App\Http\Controllers\Teacher\QuizController;
use App\Http\Controllers\Teacher\QuizQuestionController;
use App\Http\Controllers\Teacher\QuizCorrectionController;
use App\Http\Controllers\Teacher\StudentController;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

 



Route::middleware(['auth', 'teacher'])->group(function () {

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    


    // courses routes
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/create',  [CourseController::class, 'create'])->name('courses.create');
    Route::post('courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');


    // lessons routes
    Route::get('lessons/{id}', [LessonController::class, 'index'])->name('lessons.index');  
    Route::get('lessons/{id}/create',  [LessonController::class, 'create'])->name('lessons.create');
    Route::post('lessons', [LessonController::class, 'store'])->name('lessons.store');
    Route::get('lessons/{id}/edit', [LessonController::class, 'edit'])->name('lessons.edit');
    Route::put('lessons/{id}', [LessonController::class, 'update'])->name('lessons.update');
    Route::delete('lessons/{id}', [LessonController::class, 'destroy'])->name('lessons.destroy');   
         

    // quizzes routes
    Route::get('lessons/{lesson}/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('lessons/{lesson}/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
    Route::post('lessons/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
    Route::get('quizzes/{quiz}/edit', [QuizController::class, 'edit'])->name('quizzes.edit');
    Route::put('quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');
    Route::delete('quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');

    
    // quiz questions routes
    Route::get('quizzes/{quiz}/questions', [QuizQuestionController::class, 'index'])->name('quiz_questions.index');
    // --create questions
    Route::get('quizzes/{quiz}/questions/create', [QuizQuestionController::class, 'create'])->name('quiz_questions.create');
    Route::get('quizzes/{quiz}/questions/create/ai', [QuizQuestionController::class, 'createAi'])->name('quiz_questions.create_ai');
    Route::post('quizzes/{quiz}/questions', [QuizQuestionController::class, 'store'])->name('quiz_questions.store');
    Route::post('quizzes/question/ai', [QuizQuestionController::class, 'generate'])->name('quiz_questions.ai');
    // --edit questions
    Route::get('quizzes/{quiz}/questions/{question}/edit', [QuizQuestionController::class, 'edit'])->name('quiz_questions.edit');
    Route::put('quizzes/{quiz}/questions/{question}', [QuizQuestionController::class, 'update'])->name('quiz_questions.update');
    // --delete questions
    Route::delete('quizzes/{quiz}/questions/{question}', [QuizQuestionController::class, 'destroy'])->name('quiz_questions.destroy');

    

    // quizze correction routes
    Route::get('quizzes/correction', [QuizCorrectionController::class, 'index'])->name('quizzes.correction');
    Route::get('quizzes/correction/details/{quiz}/{attempt}', [QuizCorrectionController::class, 'details'])->name('quizzes.correction.details'); 
    Route::put('/quizzes/{quizId}/correction/{attemptId}', [QuizCorrectionController::class, 'submitCorrection'])->name('quizzes.correction.submit');


    // QuizCorrectionController
    // student route
    Route::get('student/enrollments', [StudentController::class, 'index'])->name('student.enrollments');

    

    
 


});

 


Route::get('slug', function(Request $request){
    // dd($request->all());
    $slug = '';
    if(!empty($request->title)){
        $slug = Str::slug(title: $request->title);
    }
    return response()->json([
        'status'=> true,
        'slug'=> $slug,
    ]);
})->name('slug');

