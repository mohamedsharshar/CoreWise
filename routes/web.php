<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::view('/jobs', 'jobs.index')->name('jobs.index');
    Route::view('/candidates', 'candidates.index')->name('candidates.index');
    Route::view('/chat', 'chat.index')->name('chat.index');
    Route::view('/settings', 'settings.index')->name('settings.index');
});

require __DIR__.'/auth.php';
