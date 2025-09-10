<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\VendorController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\SubCategoryController;
use App\Http\Controllers\Backend\ChildCategoryController;
use App\Http\Controllers\Backend\AdminVendorProfileController;
use App\Http\Controllers\Backend\ProductImageGalleryController;
use App\Models\ProductImageGallery;

Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');



/** Profile Routes  */
Route::get('profile', [ProfileController::class, 'index'])->name('profile');
Route::post('profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
Route::post('profile/update/password', [ProfileController::class, 'updatePassword'])->name('password.update');


/**Slider Route */
Route::resource('slider', SliderController::class);

/**Category Route */
Route::resource('category', CategoryController::class);

/**SubCategory Route */
Route::resource('sub-category', SubCategoryController::class);

// /**ChildCategory Route */

Route::get('get-subcategories', [ChildCategoryController::class, 'getSubCategories'])->name('get-subcategories');
Route::resource('child-category', ChildCategoryController::class);


/**Products Route */
Route::resource('brand', BrandController::class);

/**vendor Profile Route */
Route::resource('vendor-profile', AdminVendorProfileController::class);


/**Products Route */
Route::get('product/get-subcategories', [ProductController::class, 'getsubCategories'])->name('product.get-categories');
Route::get('product/get-childcategories', [ProductController::class, 'getchildCategories'])->name('product.get-childcategories');

Route::resource('products', ProductController::class);

Route::resource('products-image-gallery', ProductImageGalleryController::class);
