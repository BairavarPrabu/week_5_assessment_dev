<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you register web routes for your application.
| These routes are loaded by the RouteServiceProvider and contain
| the "web" middleware group.
|
*/

// Redirect root to login page
Route::get('/', function () {
    return redirect()->route('login');
});

//  Laravel UI Authentication Routes
Auth::routes(); 

// Dashboard route after login
Route::get('/home', [HomeController::class, 'index'])->name('home');

//  Authenticated user routes
Route::middleware(['auth'])->group(function () {

    // Dashboard (optional SB Admin 2 view)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile routes (if you have them)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('posts', PostController::class);

    Route::view('/charts', 'charts')->name('charts');
    Route::view('/tables', 'tables')->name('tables');
});
Route::middleware(['auth'])->group(function () {
    Route::resource('posts', App\Http\Controllers\PostController::class);
});
