<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\MarkController;

Route::get('/',        [LoginController::class, 'showLogin'])->name('login');
Route::post('/login',  [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('students', StudentController::class);
Route::resource('subjects', SubjectController::class);
Route::resource('academic-years', AcademicYearController::class);
Route::resource('terms', TermController::class);
Route::get('/marks/report', [MarkController::class, 'report'])->name('marks.report');
Route::resource('marks', MarkController::class)->except(['show', 'edit', 'update', 'destroy']);
});