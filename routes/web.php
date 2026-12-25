<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Callbacks\GoogleAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
});

Auth::routes();

Route::name('admin.')->prefix('admin')->middleware('role:admin|moderator')->group(function() {
    Route::get('/', \App\Http\Controllers\Admin\DashboardController::class)->name('dashboard');
    Route::resource('categories', \App\Http\Controllers\Admin\CategoriesController::class)->except('show');
    Route::resource('products', \App\Http\Controllers\Admin\ProductsController::class)->except('show');
});

//Route::name('cart.')->prefix('cart')->group(function() {
//    Route::get('/', [\App\Http\Controllers\CartController::class, ]);
//});
//
//Route::get('checkout', []);
//Route::get('orders/{vendorOrderID}')

Route::middleware('auth')->group(function () {
    Route::prefix('wishlist')->name('wishlist.')->group(function () {

    });

    Route::get('invoices/{order}', \App\Http\Controllers\InvoicesController::class);
});

//Route::name('callbacks.')->prefix('callbacks')->group(function () {
//
//})


Route::get('notify-admin', function() {

});

Route::get('google/redirect', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('google.callback');
