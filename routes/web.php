<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TrashController;
Route::resource('/student',StudentController::class);
Route::get('/trash',[TrashController::class,'trash'])->name('trash');
Route::DELETE('force-delte/{id}',[TrashController::class,'forceDelete'])->name('student-delete');
Route::get('student-restore/{id}',[TrashController::class,'StudentRestore'])->name('student-restore');