<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\BidController;
use Illuminate\Support\Facades\Route;

// Homepage (custom landing page with featured sections)
Route::get('/', [ItemController::class, 'home'])->name('home');

// Items (index + single item view)
Route::resource('items', ItemController::class)->only(['index', 'show']);

// Bid submission (store a bid in DB)
Route::post('/items/{item}/bid', [BidController::class, 'store'])->name('bids.store');

// Static pages (optional, keep these if you have the Blade views)
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/faq', 'faq')->name('faq');
Route::view('/dashboard', 'dashboard')->name('dashboard');

