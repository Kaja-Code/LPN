<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminJwtMiddleware;

Route::get('/', function () {
    return view('welcome');
});
// use App\Http\Controllers\User\HomeController;

// Route::get('/', [HomeController::class, 'index']);
use App\Http\Controllers\Admin\AuthController;

Route::get('/admin', function () {
    return view('admin.login');
});

Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware([AdminJwtMiddleware::class])->group(function() {
    Route::get('/admin/dashboard', function() { return view('admin.dashboard'); });
    Route::get('/admin/properties', [App\Http\Controllers\Admin\PropertyController::class, 'index'])->name('admin.properties.index');
    Route::get('/admin/properties/add', [App\Http\Controllers\Admin\PropertyController::class, 'create'])->name('admin.properties.add');
    Route::post('/admin/properties/store', [App\Http\Controllers\Admin\PropertyController::class, 'store'])->name('admin.properties.store');
    Route::get('/admin/lands', function() { return view('admin.lands'); });
    Route::get('/admin/rentals', function() { return view('admin.rentals'); });
});

