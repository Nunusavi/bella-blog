<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

// Public blog
Route::get('/', [BlogController::class, 'index'])->name('blog.index');
Route::get('/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/tag/{slug}', [BlogController::class, 'tag'])->name('blog.tag');
Route::get('/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Admin-only exports and private file downloads (Filament auth guard)
Route::middleware(['auth'])->prefix('admin-files')->group(function () {
    Route::get('/export/inquiries', [ExportController::class, 'inquiries'])
        ->name('admin.export.inquiries');
    Route::get('/export/registrations', [ExportController::class, 'registrations'])
        ->name('admin.export.registrations');
    Route::get('/registration/{registration}/files', [ExportController::class, 'registrationFiles'])
        ->name('admin.registration.files');
    Route::get('/file/{path}', [ExportController::class, 'serveFile'])
        ->where('path', '.*')
        ->name('admin.file');
});
