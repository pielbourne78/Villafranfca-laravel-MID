<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/testimonials', fn() => view('testimonials'))->name('testimonials');
Route::get('/contact', fn() => view('contact'))->name('contact');

Route::resource('products', ProductController::class);