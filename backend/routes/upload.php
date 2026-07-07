<?php

use App\Http\Controllers\FileUploadController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('upload')->group(function () {
    Route::post('/', [FileUploadController::class, 'store']);
    // ->middleware('can:upload-file');
    Route::delete('/{publicId}', [FileUploadController::class, 'destroy']);
    // ->middleware('can:delete-file');
});
