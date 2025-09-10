<?php

use App\Http\Controllers\Backend\VendorController;
use App\Http\Controllers\Backend\VendorProductController;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', [VendorController::class, 'dashboard'])->name('dashboard');
 

/**Product Route */
Route::get('/get-subcategories', [VendorProductController::class, 'getSubCategories'])->name('product.get-categories');
Route::get('/get-childcategories', [VendorProductController::class, 'getChildCategories'])->name('product.get-childcategories');

Route::resource('products', VendorProductController::class);