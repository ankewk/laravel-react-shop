<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CategoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Admin Routes (需要管理员权限)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
    // 仪表盘
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats']);
    
    // 产品管理
    Route::apiResource('products', ProductController::class);
    Route::post('products/bulk-action', [ProductController::class, 'bulkAction']);
    
    // 订单管理
    Route::apiResource('orders', OrderController::class)->except(['store']);
    Route::post('orders/bulk-action', [OrderController::class, 'bulkAction']);
    Route::get('orders/statistics', [OrderController::class, 'statistics']);
    Route::get('orders/export', [OrderController::class, 'export']);
    
    // 分类管理
    Route::apiResource('categories', CategoryController::class);
    Route::post('categories/bulk-action', [CategoryController::class, 'bulkAction']);
});

/*
|--------------------------------------------------------------------------
| Public Routes (公开API)
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function () {
    // 分类
    Route::get('categories', [\App\Http\Controllers\Api\CategoryController::class, 'index']);
    Route::get('categories/{category}', [\App\Http\Controllers\Api\CategoryController::class, 'show']);
    
    // 产品
    Route::get('products', [\App\Http\Controllers\Api\ProductController::class, 'index']);
    Route::get('products/{product}', [\App\Http\Controllers\Api\ProductController::class, 'show']);
    Route::get('products/search', [\App\Http\Controllers\Api\ProductController::class, 'search']);
    
    // 购物车 (需要认证)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('cart', [\App\Http\Controllers\Api\CartController::class, 'index']);
        Route::post('cart', [\App\Http\Controllers\Api\CartController::class, 'store']);
        Route::put('cart/{cart}', [\App\Http\Controllers\Api\CartController::class, 'update']);
        Route::delete('cart/{cart}', [\App\Http\Controllers\Api\CartController::class, 'destroy']);
        Route::delete('cart', [\App\Http\Controllers\Api\CartController::class, 'clear']);
        
        // 订单
        Route::get('orders', [\App\Http\Controllers\Api\OrderController::class, 'index']);
        Route::post('orders', [\App\Http\Controllers\Api\OrderController::class, 'store']);
        Route::get('orders/{order}', [\App\Http\Controllers\Api\OrderController::class, 'show']);
        
        // 用户资料
        Route::get('profile', [\App\Http\Controllers\Api\UserController::class, 'profile']);
        Route::put('profile', [\App\Http\Controllers\Api\UserController::class, 'updateProfile']);
        Route::put('profile/password', [\App\Http\Controllers\Api\UserController::class, 'updatePassword']);
    });
    
    // 认证
    Route::post('register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
    Route::post('login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->post('logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
});
