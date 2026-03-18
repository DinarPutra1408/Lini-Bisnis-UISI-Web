<?php

use Illuminate\Support\Facades\Route;

// ✅ ROUTE ROOT → Dashboard (Halaman Awal)
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// ✅ ROUTE PROFIL
Route::get('/profil', function () {
    return view('profil');
})->name('profil');

// ✅ ROUTE PROGRAM - NASIONAL & INTERNASIONAL
Route::get('/program1', function () {
    return view('program1');
})->name('program1');

Route::get('/program2', function () {
    return view('program2');
})->name('program2');

// ✅ ROUTE DASHBOARD (Auth Required) - Halaman Utama
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';