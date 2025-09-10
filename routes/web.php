<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');

});

Route::resource('products', ProductController::class);
//// نمایش لیست همه محصولات
//Route::get('/products', [ProductController::class, 'index'])->name('products.index');
//
//// نمایش فرم ایجاد محصول جدید
//Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
//
//// ذخیره محصول جدید
//Route::post('/products', [ProductController::class, 'store'])->name('products.store');
//
//// نمایش یک محصول خاص
//Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
//
//// نمایش فرم ویرایش محصول
//Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
//
//// آپدیت محصول
//Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
//
//// حذف محصول
//Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::get('/shop', [ProductController::class, 'shopIndex'])->name('shop.index');

Route::get('/shop/products/{product}', [ProductController::class, 'show'])->name('shop.products.show');



Route::prefix('admin')->group(function () {
    Route::resource('products', ProductController::class);
});
