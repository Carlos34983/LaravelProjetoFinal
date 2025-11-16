<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', fn() => redirect('/login'));

Route::middleware(['auth'])->group(function () {
    Route::get('/home', fn() => view('home'))->name('home');
    Route::resource('buses', BusController::class);
});

Route::get('/', function () {
    return view('home');
})->middleware('auth')->name('home');


require __DIR__.'/auth.php';
