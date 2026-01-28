<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentFolderController;

Route::get('/', function () {
    return view('welcome');
});

// Language Switcher
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/profile/skills', [ProfileController::class, 'updateSkills'])->name('profile.skills.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Document Routes (Profile)
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::patch('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Documents Management Page
    Route::get('/documents', [DocumentFolderController::class, 'index'])->name('documents.index');

    // Folder Routes
    Route::post('/folders', [DocumentFolderController::class, 'store'])->name('folders.store');
    Route::get('/folders/{folder}', [DocumentFolderController::class, 'show'])->name('folders.show');
    Route::patch('/folders/{folder}', [DocumentFolderController::class, 'update'])->name('folders.update');
    Route::delete('/folders/{folder}', [DocumentFolderController::class, 'destroy'])->name('folders.destroy');
    Route::get('/folders/{folder}/access', [DocumentFolderController::class, 'getFolderAccess'])->name('folders.access');
    Route::post('/folders/{folder}/access', [DocumentFolderController::class, 'updateFolderAccess'])->name('folders.access.update');

    // Document Management
    Route::post('/documents/upload', [DocumentFolderController::class, 'uploadDocument'])->name('documents.upload');
    Route::get('/documents/{document}/details', [DocumentFolderController::class, 'showDocument'])->name('documents.details');
    Route::patch('/documents/{document}/move', [DocumentFolderController::class, 'moveDocument'])->name('documents.move');

    // User Search for Sharing
    Route::get('/users/search', [DocumentFolderController::class, 'searchUsers'])->name('users.search');

    Route::view('/jobs', 'jobs.index')->name('jobs.index');
    Route::view('/candidates', 'candidates.index')->name('candidates.index');
    Route::view('/chat', 'chat.index')->name('chat.index');
    Route::view('/settings', 'settings.index')->name('settings.index');
});

require __DIR__.'/auth.php';
