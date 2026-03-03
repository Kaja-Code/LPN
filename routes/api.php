<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminJwtMiddleware;
// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;

Route::prefix('admin')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware([AdminJwtMiddleware::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index']); // return admin info
        Route::get('/profile', [ProfileController::class, 'getProfile']);
        Route::post('/change-password', [ProfileController::class, 'changePassword']);
    });

});