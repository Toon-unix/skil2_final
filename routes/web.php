<?php

use App\Livewire\Shop\Index as ShopIndex;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('shop', ShopIndex::class)
        ->middleware('client')
        ->name('shop.index');
});

require __DIR__.'/settings.php';
