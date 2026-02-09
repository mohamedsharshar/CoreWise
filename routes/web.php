<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentFolderController;
use App\Http\Controllers\OcrController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\HrDashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Language Switcher
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// CSRF Token Refresh
Route::get('/refresh-csrf', function () {
    return response()->json(['token' => csrf_token()]);
})->middleware('web');

Route::middleware(['auth', 'verified'])->group(function () {

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/profile/skills', [ProfileController::class, 'updateSkills'])->name('profile.skills.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Document Routes (Profile)
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::patch('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Dashboard Routes Group
    Route::prefix('dashboard')->group(function () {

        // Main Dashboard
        Route::get('/', function () {
            return view('dashboard.index');
        })->name('dashboard');

        // HR Dashboard - Protected by HR role
        Route::middleware(['hr'])->group(function () {
            Route::get('/hr', [HrDashboardController::class, 'index'])->name('dashboard.hr');
            
            // Candidates - HR Only
            Route::view('/candidates', 'candidates.index')->name('dashboard.candidates');
        });

        // Jobs
        Route::view('/jobs', 'jobs.index')->name('dashboard.jobs');

        // Chat
        Route::view('/chat', 'chat.index')->name('dashboard.chat');

        // OCR - Upload and Extract
        Route::get('/ocr', [OcrController::class, 'index'])->name('dashboard.ocr');
        Route::post('/ocr/save', [OcrController::class, 'store'])->name('dashboard.ocr.save');
        Route::get('/ocr/history/{id}', [OcrController::class, 'show'])->name('dashboard.ocr.show');
        Route::get('/ocr/history-paginate', [OcrController::class, 'paginate'])->name('dashboard.ocr.paginate');
        Route::delete('/ocr/history/{id}', [OcrController::class, 'destroy'])->name('dashboard.ocr.destroy');

        // Attendance
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('dashboard.attendance');
        Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('dashboard.attendance.checkin');
        Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('dashboard.attendance.checkout');
        Route::post('/attendance/cancel-checkout', [AttendanceController::class, 'cancelCheckOut'])->name('dashboard.attendance.cancel.checkout');
        Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('dashboard.attendance.history');
        Route::post('/attendance/leave-request', [AttendanceController::class, 'submitLeaveRequest'])->name('dashboard.attendance.leave.request');

        // Settings
        Route::view('/settings', 'settings.index')->name('dashboard.settings');

        // Documents Management
        Route::get('/documents', [DocumentFolderController::class, 'index'])->name('dashboard.documents');
        Route::post('/documents/upload', [DocumentFolderController::class, 'uploadDocument'])->name('dashboard.documents.upload');
        Route::post('/documents/create', [DocumentFolderController::class, 'createDocument'])->name('dashboard.documents.create');
        Route::get('/documents/{document}/details', [DocumentFolderController::class, 'showDocument'])->name('dashboard.documents.details');
        Route::get('/documents/{document}/preview', [DocumentFolderController::class, 'previewDocument'])->name('dashboard.documents.preview');
        Route::get('/documents/{document}/content', [DocumentFolderController::class, 'getDocumentContent'])->name('dashboard.documents.content');
        Route::post('/documents/{document}/save', [DocumentFolderController::class, 'saveDocumentContent'])->name('dashboard.documents.save');
        Route::patch('/documents/{document}/move', [DocumentFolderController::class, 'moveDocument'])->name('dashboard.documents.move');
        Route::delete('/documents/{document}', [DocumentFolderController::class, 'destroyDocument'])->name('dashboard.documents.destroy');
        Route::get('/documents/{document}/download', [DocumentFolderController::class, 'downloadDocument'])->name('dashboard.documents.download');

        // Folders
        Route::post('/folders', [DocumentFolderController::class, 'store'])->name('dashboard.folders.store');
        Route::get('/folders/{folder}', [DocumentFolderController::class, 'show'])->name('dashboard.folders.show');
        Route::get('/folders/{folder}/details', [DocumentFolderController::class, 'show'])->name('dashboard.folders.details');
        Route::patch('/folders/{folder}', [DocumentFolderController::class, 'update'])->name('dashboard.folders.update');
        Route::patch('/folders/{folder}/move', [DocumentFolderController::class, 'moveFolder'])->name('dashboard.folders.move');
        Route::delete('/folders/{folder}', [DocumentFolderController::class, 'destroy'])->name('dashboard.folders.destroy');
        Route::get('/folders/{folder}/download', [DocumentFolderController::class, 'downloadFolder'])->name('dashboard.folders.download');
        Route::get('/folders/{folder}/access', [DocumentFolderController::class, 'getFolderAccess'])->name('dashboard.folders.access');
        Route::post('/folders/{folder}/access', [DocumentFolderController::class, 'updateFolderAccess'])->name('dashboard.folders.access.update');

        // User Search for Sharing
        Route::get('/users/search', [DocumentFolderController::class, 'searchUsers'])->name('dashboard.users.search');
    });
});

require __DIR__.'/auth.php';
