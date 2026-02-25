<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminJwtMiddleware;

Route::get('/', function () {
    return view('welcome');
});
// use App\Http\Controllers\User\HomeController;

// Route::get('/', [HomeController::class, 'index']);
Route::get('/admin', function () {
    return view('admin.login');
});

Route::middleware([AdminJwtMiddleware::class])->group(function() {
    Route::get('/admin/dashboard', function() { return view('admin.dashboard'); });
    Route::get('/admin/properties', function() { return view('admin.properties'); });
});

