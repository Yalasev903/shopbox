<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\OrderController;

Route::apiResource('products', ProductController::class);

Route::apiResource('categories', CategoryController::class);

// Публичный просмотр комментариев к товару
Route::get('products/{product}/comments', [CommentController::class, 'index']);

// Добавление и удаление комментариев (только авторизованные)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('comments', CommentController::class)->only(['store', 'destroy']);
    // История покупок и заказы
    Route::apiResource('orders', OrderController::class)->only(['index', 'store', 'show']);
});

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth:sanctum');
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
