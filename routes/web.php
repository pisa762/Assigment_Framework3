<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FormController;

Route::get('/', [PageController::class, 'welcome']);
Route::get('/welcome', [PageController::class, 'welcome']);
// Route::get('/welcome', function () {
//     $title = 'Welcome';
//     $name = 'pisa';
//     $major = 'CS';
//     $university = 'life';
//     return view('welcome', compact('title', 'name', 'major', 'university'));
// });


// Route::get('/about', function () {
//     $abouttittle = 'About us';
//     return view('about', compact('abouttittle'));
// });
Route::get('/about', [PageController::class, 'about']);
Route::get('/contact', [PageController::class, 'contact']);
Route::get('/service', [PageController::class, 'service']);
Route::get('/product', [PageController::class, 'product']);

// Route::get('/contact', function () {
//     $contact = 'Contact us with this number 0969988937';
//     return view('contact', compact('contact'));
// });

// Route::get('/service', function () {
//     $serv = 'Our service';
//     $info = 'contact us with pisethpisa@gmail.com';
//     return view('service', compact('serv', 'info'));
// });

Route::get('/profile', [ProfileController::class, 'profile']);
Route::get('/form', [FormController::class, 'show'])->name('form.show');
Route::post('/form', [FormController::class, 'store'])->name('form.store');
Route::get('/form/result', [FormController::class, 'result'])->name('form.result');