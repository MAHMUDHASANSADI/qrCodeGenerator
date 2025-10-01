<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrCodeController;

Route::get('/', [QrCodeController::class, 'index'])->name('qrcode.index');
Route::post('/generate', [QrCodeController::class, 'generate'])->name('qrcode.generate');
Route::get('/download/{text}', [QrCodeController::class, 'download'])->name('qrcode.download');
