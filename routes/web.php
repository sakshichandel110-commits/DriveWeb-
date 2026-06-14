<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/rides', [PageController::class, 'rides'])->name('rides');
Route::get('/technology', [PageController::class, 'technology'])->name('technology');
Route::get('/safety', [PageController::class, 'safety'])->name('safety');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/community', [PageController::class, 'community'])->name('community');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');
