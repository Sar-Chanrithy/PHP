<?php

use App\Http\Controllers\ManyToMany;
use App\Http\Controllers\OneToManyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OneToOneController;

// Route::get('/', [OneToOneController::class, 'index']);
// Route::get('destroy', [OneToOneController::class, 'destroy']);

// Route::get("/", [OneToManyController::class, 'index']);

Route::get('/student', [ManyToMany::class, 'getstudents']);
Route::get('/course', [ManyToMany::class, 'getcourses']);