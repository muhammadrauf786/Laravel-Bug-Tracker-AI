<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BugController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [BugController::class, 'index'])->name('bugs.index');
Route::post('/bugs', [BugController::class, 'store'])->name('bugs.store');
