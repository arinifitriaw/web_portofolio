<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortofolioController;

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::get('/', [PortofolioController::class, 'index'])
    ->middleware('auth')
    ->name('home');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return view('profile.index');
    });
    Route::get('/skills', function () {
        return view('skills.index');
    });
    Route::get('/experiences', function () {
        return view('experiences.index');
    });
    Route::get('/projects', function () {
        return view('projects.index');
    });
    Route::get('/contacts', function () {
        return view('contacts.index');
    });

});


