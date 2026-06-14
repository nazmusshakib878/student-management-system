<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;



Route::get('/', function () {
    return view('layout');
});

Route::resource('/students', StudentController::class);

Route::resource('/teachers', TeacherController::class);

Route::resource('/courses', CourseController::class);

Route::resource('/batches', BatchController::class);

Route::resource('/enrollments', EnrollmentController::class);

Route::resource('/payments', PaymentController::class);


Route::get('report/report1/{pid}', [ReportController::class,'report1']);


// use App\Http\Controllers\PDFcontroller;
// use App\Http\Controllers\StudentPDFController;
// Route::get('/students/{id}', [StudentPDFController::class, 'show'])->name('students.show');
// Route::get('/students/{id}/download', [StudentPDFController::class, 'downloadPDF'])->name('students.download');
