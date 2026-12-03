<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ExplorerController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StepUpController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/documents');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    Route::post('/documents/{document}/publish', [DocumentController::class, 'publish'])->name('documents.publish');

    Route::get('/explorer', [ExplorerController::class, 'index'])->name('explorer.index');
    Route::post('/explorer', [ExplorerController::class, 'evaluate'])->name('explorer.evaluate');

    Route::get('/step-up', [StepUpController::class, 'show'])->name('step-up.show');
    Route::post('/step-up', [StepUpController::class, 'store'])->name('step-up.store');

    Route::post('/impersonate/{user}', [ImpersonationController::class, 'start'])->name('impersonate.start');
    Route::post('/impersonate/stop', [ImpersonationController::class, 'stop'])->name('impersonate.stop');
});
