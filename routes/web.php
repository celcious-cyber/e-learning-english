<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUnitController;

// Student Learning View Routes
Route::get('/', [StudentController::class, 'howToUse'])->name('student.how-to-use');
Route::get('/unit/{slug}', [StudentController::class, 'showUnit'])->name('student.unit');

// Admin Auth Routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin CMS Routes (Protected by session authentication middleware)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Units resource routes
    Route::resource('units', AdminUnitController::class)->except(['index', 'show']);

    // Vocabularies nested routes
    Route::post('units/{unit}/vocabularies', [AdminUnitController::class, 'storeVocab'])->name('vocabularies.store');
    Route::put('vocabularies/{vocabulary}', [AdminUnitController::class, 'updateVocab'])->name('vocabularies.update');
    Route::delete('vocabularies/{vocabulary}', [AdminUnitController::class, 'destroyVocab'])->name('vocabularies.destroy');

    // Reading Passage route
    Route::put('units/{unit}/passage', [AdminUnitController::class, 'updatePassage'])->name('passage.update');

    // Quizzes nested routes
    Route::post('units/{unit}/quizzes', [AdminUnitController::class, 'storeQuiz'])->name('quizzes.store');
    Route::put('quizzes/{quiz}', [AdminUnitController::class, 'updateQuiz'])->name('quizzes.update');
    Route::delete('quizzes/{quiz}', [AdminUnitController::class, 'destroyQuiz'])->name('quizzes.destroy');
});
