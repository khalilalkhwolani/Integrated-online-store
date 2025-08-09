<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
Route::get('/', [ShopController::class, 'index']);



// Route::get('/', [ShopController::class, 'index'])->name('welcome');


Route::get('/admin', [ProductController::class, 'index']);

Route::get('/shops', [ShopController::class ,'index'])->name('shops.index');

Route::get('/shops/shop', [ShopController::class, 'shop'])->name('shops.shop');

Route::get('/shops/detail', [ShopController::class, 'detail'])->name('shops.detail');

Route::get('/shops/cart', [ShopController::class, 'cart'])->name('shops.cart');

Route::get('/shops/checkout', [ShopController::class, 'checkout'])->name('shops.checkout');



Route::post('/admin', [ProductController::class, 'store'])->name('admin.store');



Route::get('/admin/add_product', [ProductController::class, 'add_product'])->name('admin.add_product');

Route::get('/admin/users', [ProductController::class, 'users'])->name('admin.users');


Route::get('/admin/{categories}', [ProductController::class, 'categories'])->name('admin.users');


    // Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');











// Route::get('/shops', function () {
//     return view('shops.');
// });

// // للزوار
// Route::get('/shops', function () {
//     return view('shops.index');
// });
// // Route::get('/shops/products', [ProductController::class, 'shop']);
// // Route::get('/shops/detail/{id}', [ProductController::class, 'detail']);

// // للوحة التحكم
// Route::prefix('admin')->group(function () {






    // Route::get('/add_product', [ProductController::class , 'add_product'])->name("admin.add_product");

    // Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');

    // Route::get('/product', [ProductController::class, 'adminProducts']);

    // Route::get('/products/create', [ProductController::class, 'create']);
    // Route::post('/products', [ProductController::class, 'store']);
// });

// Route::get('/', function () {
//     return view('shop');
// });

// Route::get('/', function () {
//     return view('login');
// });
// Route::get('/', function () {
//     return view('register');
// });

// Route::get('/', function () {
//     return view('detail');
// });

