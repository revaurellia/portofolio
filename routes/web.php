<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortofolioController;

Route::get('/', [PortofolioController::class, 'index'])->name('home');
Route::post('/contact', [PortofolioController::class, 'sendMessage'])->name('contact.send');