<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('students.index');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::resource('students', StudentController::class);
});