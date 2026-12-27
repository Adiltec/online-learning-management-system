<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\StudyController;
use App\Http\Controllers\TeachController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(StudyController::class)->group(function () {
    Route::get('/', 'catalogue');
    Route::get('/courses/{course}', 'course');
    Route::get('/verify', 'verify')->middleware('throttle:30,1');
});

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::view('/register', 'register');
    Route::middleware('throttle:5,1')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/register', RegisterController::class);
    });
});

Route::middleware(['auth', 'role'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::controller(StudyController::class)->group(function () {
        Route::get('/my-courses', 'mine');
        Route::post('/courses/{course}/enrol', 'enrol');
        Route::get('/lessons/{lesson}', 'lesson');
        Route::post('/lessons/{lesson}/finish', 'finish');
        Route::get('/courses/{course}/quiz', 'quiz');
        Route::post('/courses/{course}/quiz', 'answer');
        Route::get('/certificates/{enrolment}', 'certificate');
    });

    // scopeBindings: a lesson or question must belong to the course in the address.
    Route::middleware('role:admin,instructor')->prefix('teach')->controller(TeachController::class)->scopeBindings()->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{course}', 'edit');
        Route::put('/{course}', 'update');
        Route::post('/{course}/lessons', 'saveLesson');
        Route::put('/{course}/lessons/{lesson}', 'saveLesson');
        Route::delete('/{course}/lessons/{lesson}', 'deleteLesson');
        Route::post('/{course}/questions', 'addQuestion');
        Route::delete('/{course}/questions/{question}', 'deleteQuestion');
        Route::get('/{course}/students/{format}', 'export')->whereIn('format', ['csv', 'xlsx', 'pdf']);
    });
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'store', 'update']);
    });
});
