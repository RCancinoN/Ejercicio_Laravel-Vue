<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderProductsController;
use App\Http\Controllers\ShippingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/productos', [ProductController::class,'index'])->name('productos.index');
Route::get('/clientes', [ClientController::class,'index'])->name('clientes.index');
Route::post('/clientes', [ClientController::class,'store'])->name('clientes.store');
Route::get('/direcciones/{client_id}', [AddressController::class,'show'])->name('address.show');
Route::post('/direcciones/{client_id}/direcciones', [AddressController::class,'store'])->name('address.store');
Route::post('/order', [OrderController::class,'store'])->name('order.store');
Route::get('/order', [OrderController::class,'index'])->name('order.index');
Route::get('/orderProducts/{order_id}', [OrderProductsController::class,'show'])->name('orderProducts.show');
Route::get('/shipping', [ShippingController::class,'index'])->name('shipping.index');