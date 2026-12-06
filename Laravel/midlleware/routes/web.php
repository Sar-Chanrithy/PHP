<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/register', 'register')->name('register');
    Route::post('/store', 'store')->name('store');

    Route::get('/login', 'login')->name('login');
    Route::post('/authenticate', 'authenticate')->name('authenticate');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')->controller(DashboardController::class)->group(function () {
        Route::get('/admin/dashboard', 'admin')->name('admin.dashboard');
    });

    Route::middleware('role:instructor')->controller(DashboardController::class)->group(function () {
        Route::get('/instructor/dashboard', 'instructor')->name('instructor.dashboard');
    });

    Route::middleware('role:student')->controller(DashboardController::class)->group(function () {
        Route::get('/student/dashboard', 'student')->name('student.dashboard');
    });

    Route::resource('courses', CourseController::class);
});