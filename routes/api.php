<?php
use App\Http\Controllers\TelegramController;
use Illuminate\Support\Facades\Route;

Route::post('/telegram/log', [TelegramController::class, 'log']);
Route::post('/telegram/buy-orders', [TelegramController::class, 'storeBuyOrder']);
Route::post('/telegram/sell-orders', [TelegramController::class, 'storeSellOrder']);

Route::get('/telegram/product-types', [TelegramController::class, 'productTypes']);
