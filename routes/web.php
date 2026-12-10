<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/stays', [SiteController::class, 'stays'])->name('stays');
Route::get('/stays/{slug}', [SiteController::class, 'show'])->name('stay.show');
Route::get('/stays/{slug}/book', [SiteController::class, 'book'])->middleware('throttle:10,1')->name('stay.book');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', [SiteController::class, 'enquiry'])->middleware('throttle:5,1')->name('contact.submit');
