<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TouristController;
use App\Http\Controllers\ContactController;

Route::get('/', [TouristController::class, 'index'])->name('tourists.index');

Route::get('/tourist/{id}', [TouristController::class, 'show'])->name('tourists.show');

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');