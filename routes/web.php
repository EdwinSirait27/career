<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CareerController;

// Route::get('/welcome', function () {
//     return view('welcome');
// });
Route::get('/', [CareerController::class, 'index'])->name('career.index');
Route::get('about-us', [CareerController::class, 'indexabout'])->name('about-us.indexabout');
