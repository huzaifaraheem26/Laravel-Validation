<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return redirect()->route('users.create');
});


Route::resource('users', UserController::class);


Route::get('/upload-form', [UserController::class, 'uploadForm'])->name('upload.form');
Route::post('/upload-file', [UserController::class, 'uploadFile'])->name('upload.file');
