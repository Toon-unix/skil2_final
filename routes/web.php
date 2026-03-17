<?php

use App\Http\Controllers\ShopCheckoutController;
use App\Livewire\Admin\FarmManage;
use App\Livewire\Admin\ProductManage;
use App\Livewire\Admin\UserManage;
use App\Livewire\Admin\WarehouseOrders;
use App\Livewire\Admin\WarehouseManage;
use App\Livewire\Shop\Index as ShopIndex;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index')->name('home');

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


    Route::middleware(['admin'])->group(function () {
        Route::get('/users', UserManage::class)->name('users.index');
        Route::get('/farms', FarmManage::class)->name('farms.index');
        Route::get('/products', ProductManage::class)->name('products.index');
        Route::get('/warehouses', WarehouseManage::class)->name('warehouses.index');
        Route::get('/admin/warehouse-orders', WarehouseOrders::class)->name('admin.warehouse-orders');
    });

});


require __DIR__.'/settings.php';
