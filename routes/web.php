<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/thank-you', [PageController::class, 'thankYou'])->name('thank-you');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/services', [PageController::class, 'servicesIndex'])->name('services.index');
Route::get('/services/{service:slug}', [PageController::class, 'servicesShow'])->name('services.show');
