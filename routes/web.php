<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KepsekViewController;
use App\Http\Controllers\LetterCategoryController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\LetterDocumentController;
use App\Http\Controllers\LetterRequestController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('letters/{letter}/download', [LetterDocumentController::class, 'downloadApproved'])->name('letters.download');
    Route::get('letters/{letter}/print', [LetterDocumentController::class, 'printApproved'])->name('letters.print');
    Route::get('letters/{letter}/download-stamped', [LetterDocumentController::class, 'downloadStamped'])->name('letters.download.stamped');

    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', LetterCategoryController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('letters/create/step2', [LetterController::class, 'createStep2'])->name('letters.create.step2');
        Route::post('letters/step1', [LetterController::class, 'storeStep1'])->name('letters.store.step1');
        Route::resource('letters', LetterController::class);
        Route::post('letters/{letter}/upload-stamped', [LetterDocumentController::class, 'uploadStamped'])->name('letters.upload.stamped');
        Route::post('requests/{letterRequest}/process', [ApprovalController::class, 'processRequest'])->name('requests.process');
    });

    Route::middleware('role:guru,orang_tua')->group(function () {
        Route::resource('requests', LetterRequestController::class)->only(['index', 'create', 'store', 'show']);
    });

    Route::middleware('role:kepala_sekolah')->group(function () {
        Route::get('approvals', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::get('approvals/{letter}', [ApprovalController::class, 'show'])->name('approvals.show');
        Route::post('approvals/{letter}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('approvals/{letter}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');
        Route::post('profile/signature', [ProfileController::class, 'updateSignature'])->name('profile.signature');
        Route::get('surat-keluar', [KepsekViewController::class, 'lettersIndex'])->name('kepsek.letters.index');
        Route::get('surat-keluar/{letter}', [KepsekViewController::class, 'lettersShow'])->name('kepsek.letters.show');
        Route::get('surat-masuk', [KepsekViewController::class, 'requestsIndex'])->name('kepsek.requests.index');
        Route::get('surat-masuk/{letterRequest}', [KepsekViewController::class, 'requestsShow'])->name('kepsek.requests.show');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
