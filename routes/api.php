<?php

use App\Services\AiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');





// Route::get('/test-ai', function (AiClient $ai) {
//     return $ai->summarize("hello pro", 2, 'en');
// });


