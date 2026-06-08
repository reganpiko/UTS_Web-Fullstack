<?php

use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\OrderController;
// Rute untuk melihat semua menu
Route::get('/menus', [MenuController::class, 'index']);

Route::post('/orders', [OrderController::class, 'store']);
// Rute untuk melihat detail satu menu berdasarkan ID
Route::get('/menus/{id}', [MenuController::class, 'show']);

// Rute untuk melihat semua pesanan yang masuk
Route::get('/orders', [OrderController::class, 'index']);

// Rute untuk memperbarui status pesanan berdasarkan ID tertentu
Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus']);

// Rute untuk edit dan hapus pesanan
Route::put('/orders/{id}', [OrderController::class, 'update']);
Route::delete('/orders/{id}', [OrderController::class, 'destroy']);