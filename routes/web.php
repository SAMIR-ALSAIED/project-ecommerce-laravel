<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Models\Cart;
use App\Http\Controllers\Admin\DashbordController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CatgoreyController;


Route::get('/', [HomeController::class, 'Homepage']);
Route::get('product', [HomeController::class, 'Getproducts'])->name('product');


Route::get('productdetail/{id}', [HomeController::class, 'productdetail'])->name('product.show');


// cart

Route::get('cart', [CartController::class, 'index'])->name('product.cart')->middleware('auth');
Route::post('cart/add/{productId}', [CartController::class, 'AddProductCart'])->middleware('auth')->name('cart.add');

Route::put('cart/update/{id}', [CartController::class, 'updateQuantity'])
     ->name('cart.update')
     ->middleware('auth');


Route::delete('cart/remove/{id}', [CartController::class, 'removeProduct'])
     ->name('cart.remove')
     ->middleware('auth');







// admin

Route::prefix('admin')->group(function () {

    Route::get('/dashbord', [DashbordController::class, 'index'])->name('dashbord.index')->middleware('auth');

    

    // product

    Route::get('/product', [ProductController::class, 'index'])->name('product.index');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::get('/product/delete/{id}', [ProductController::class, 'destroy'])->name('product.destroy');


// catgorey

    Route::get('catgorey', [CatgoreyController::class,'index'])->name('catgorey.index');

  Route::get('/catgorey/create', [CatgoreyController::class, 'create'])->name('catgorey.create');
    Route::post('/catgorey/store', [CatgoreyController::class, 'store'])->name('catgorey.store');
//     Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
//     Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/catgorey/delete/{id}', [CatgoreyController::class, 'destroy'])->name('catgorey.destroy');



});

// catgorey






Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'Homepage'])->name('home');


