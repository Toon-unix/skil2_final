<?php

use App\Livewire\FarmManage;
use App\Livewire\ProductManage;
use App\Livewire\UserManage;
use App\Livewire\WarehouseManage;
use App\Livewire\Shop\Index as ShopIndex;

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('shop', ShopIndex::class)
        ->middleware('client')
        ->name('shop.index');


    Route::middleware(['admin'])->group(function () {
        Route::get('/users', UserManage::class)->name('users.index');
        Route::get('/farms', FarmManage::class)->name('farms.index');
        Route::get('/products', ProductManage::class)->name('products.index');
        Route::get('/warehouses', WarehouseManage::class)->name('warehouses.index');
    });
});


require __DIR__.'/settings.php';
