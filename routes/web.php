<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CollegeController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/college', [CollegeController::class, 'index'])->name('college.index');
Route::post('/college', [CollegeController::class, 'store'])->name('college.store');

