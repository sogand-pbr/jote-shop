<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');

});

Route::resource('products', ProductController::class);

Route::get('/shop', [ProductController::class, 'shopIndex'])->name('shop.index');


Route::prefix('admin')->group(function () {
    Route::resource('products', ProductController::class);
});
