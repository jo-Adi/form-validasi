<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/contact', [ContactController::class, 'index'])->name('contact.form');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.submit');

// Tambahan:
Route::get('/contact/list', [ContactController::class, 'list'])->name('contact.list');
Route::get('/contact/{id}', [ContactController::class, 'show'])->name('contact.show');
Route::delete('/contact/{id}', [ContactController::class, 'destroy'])->name('contact.delete');
