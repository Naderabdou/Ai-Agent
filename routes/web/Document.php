<?php

use App\Http\Controllers\AdminDocumentController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/documents')->middleware('auth')->group(function () {

    Route::get('/', [AdminDocumentController::class, 'index'])->name('admin.documents.index');
    Route::post('/', [AdminDocumentController::class, 'store'])->name('admin.documents.store');
    Route::delete('/{id}', [AdminDocumentController::class, 'destroy'])->name('documents.destroy');
});
