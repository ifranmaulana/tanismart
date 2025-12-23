<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthControllerApi;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\MitraController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\CheckoutController;
use Illuminate\Support\Facades\Storage;

// Public routes (tanpa authentication)
Route::post('/login', [AuthControllerApi::class, 'loginproses']);
Route::post('/register', [AuthControllerApi::class, 'registerproses']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/artikel/{id}',     [HomeController::class, 'artikeldetail']);
Route::get('/produk/{id}', [HomeController::class, 'produkdetail']);
Route::get('produk', [ProdukController::class, 'index']);

// Protected routes (membutuhkan authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthControllerApi::class, 'logout']);
    
    // // User routes
    // Route::get('/user', function (Request $request) {
    //     return response()->json([
    //         'success' => true,
    //         'user' => $request->user()
    //     ]);
    // });
    Route::get('/user', [AuthControllerApi::class, 'getUser']);
    
    // Cart routes
    Route::get('/keranjang', [HomeController::class, 'keranjang']);
    Route::post('/keranjang/tambah', [HomeController::class, 'cartsimpan']);
    Route::put('/keranjang/update', [HomeController::class, 'keranjangupdate']);
    Route::delete('/keranjang/hapus/{id}', [HomeController::class, 'keranjanghapus']);
    Route::get('/keranjang/total', [HomeController::class, 'keranjangtotal']);
    
    // Comment routes
    Route::post('/komentar', [HomeController::class, 'komentarsimpan']);
    
    // Checkout routes
    Route::get('/checkout', [HomeController::class, 'checkout']);
    Route::post('/checkout/process', [CheckoutController::class, 'process']);
    Route::post('/checkout/cart', [CheckoutController::class, 'createOrderFromCart']);
    Route::get('/checkout/{transaction}', [CheckoutController::class, 'checkout']);
    Route::post('/checkout/payment', [CheckoutController::class, 'store']);
    Route::get('/checkout/success/{transactionId}', [CheckoutController::class, 'success']);
    Route::post('/checkout/update-status/{transactionId}', [CheckoutController::class, 'updateStatusOnSuccess']);
    
    // Profile routes
    Route::get('/profile', [AuthControllerApi::class, 'getUser']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword']);
    Route::get('/profile/orders', [ProfileController::class, 'orders']);
    Route::get('/profile/orders/{id}', [ProfileController::class, 'showOrder']);
    Route::get('/profile/wishlist', [ProfileController::class, 'wishlist']);
    Route::post('/profile/wishlist', [ProfileController::class, 'addToWishlist']);
    Route::delete('/profile/wishlist/{id}', [ProfileController::class, 'removeFromWishlist']);
    
    // Mitra routes
    // Route::prefix('mitra')->group(function () {
    //     Route::get('/dashboard', [MitraController::class, 'dashboard']);
    //     Route::get('/produk', [MitraController::class, 'produk']);
    //     Route::post('/produk', [MitraController::class, 'produksimpan']);
    //     Route::get('/produk/{id}/edit', [MitraController::class, 'produkedit']);
    //     Route::put('/produk/{id}', [MitraController::class, 'produkupdate']);
    //     Route::delete('/produk/{id}', [MitraController::class, 'produkhapus']);
    // });
});

