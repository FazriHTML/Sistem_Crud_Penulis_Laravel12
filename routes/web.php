<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\PenulisController;

Route::get('/', function () {
    return view('test.home');
})->name('home');

Route::get('/home', function () {
    return view('test.home');
})->name('home');

Route::get('/about', function () {
    return view('test.about'); 
})->name('about');

Route::get('/contact', function () {
    return view('test.contact'); 
})->name('contact');

Route::resource('penulis', PenulisController::class);

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Include file settings dan auth
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';