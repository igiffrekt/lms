<?php

use App\Http\Controllers\frontend\CourseController;
use App\Http\Controllers\frontend\MycourseController;
use App\Http\Controllers\frontend\SubscribedController;
use Illuminate\Support\Facades\Route;

Route::controller(CourseController::class)->group(function () {
    Route::get('compare', 'compare')->name('compare');
});

Route::controller(MycourseController::class)->middleware('auth')->group(function () {
    Route::get('Invoice/{id}', 'invoice')->name('invoice');
});

// Student Exams (VIZ-11, VIZ-12, VIZ-17, VIZ-21)
Route::middleware(['auth'])->prefix('my-exams')->group(function () {
    Route::get('/', [App\Http\Controllers\Student\ExamController::class, 'index'])->name('student.exam.index');
    Route::get('/{id}', [App\Http\Controllers\Student\ExamController::class, 'show'])->name('student.exam.show');
    Route::post('/{id}/start', [App\Http\Controllers\Student\ExamController::class, 'start'])->name('student.exam.start');
    Route::get('/{id}/take/{attempt}', [App\Http\Controllers\Student\ExamController::class, 'take'])->name('student.exam.take');
    Route::post('/{id}/attempt/{attempt}/save', [App\Http\Controllers\Student\ExamController::class, 'saveAnswer'])->name('student.exam.save');
    Route::get('/{id}/attempt/{attempt}/confirm', [App\Http\Controllers\Student\ExamController::class, 'confirmSubmit'])->name('student.exam.confirm');
    Route::post('/{id}/attempt/{attempt}/submit', [App\Http\Controllers\Student\ExamController::class, 'submit'])->name('student.exam.submit');
    Route::get('/{id}/result/{attempt}', [App\Http\Controllers\Student\ExamController::class, 'result'])->name('student.exam.result');
    Route::get('/{id}/solutions/{attempt}', [App\Http\Controllers\Student\ExamController::class, 'solutions'])->name('student.exam.solutions');
    Route::post('/{id}/attempt/{attempt}/comment', [App\Http\Controllers\Student\ExamController::class, 'submitComment'])->name('student.exam.comment');
});
