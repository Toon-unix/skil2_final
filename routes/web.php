<?php

use App\Livewire\Shop\Index as ShopIndex;
use App\Http\Controllers\ShopCheckoutController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('shop', ShopIndex::class)
        ->middleware('client')
        ->name('shop.index');

    Route::get('shop/checkout/success/{pendingId}', [ShopCheckoutController::class, 'success'])
        ->middleware('client')
        ->name('shop.checkout.success');

    Route::get('shop/checkout/cancel/{pendingId}', [ShopCheckoutController::class, 'cancel'])
        ->middleware('client')
        ->name('shop.checkout.cancel');
});

require __DIR__.'/settings.php';
