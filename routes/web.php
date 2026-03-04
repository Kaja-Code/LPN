<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminJwtMiddleware;

Route::get('/', function () {
    return view('welcome');
});
// use App\Http\Controllers\User\HomeController;

// Route::get('/', [HomeController::class, 'index']);
use App\Http\Controllers\Admin\AuthController;
// Admin Routes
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
    Route::get('/admin/properties/{id}', [App\Http\Controllers\Admin\PropertyController::class, 'show'])->name('admin.properties.show');
    Route::get('/admin/properties/{id}/edit', [App\Http\Controllers\Admin\PropertyController::class, 'edit'])->name('admin.properties.edit');
    Route::post('/admin/properties/update/{id}', [App\Http\Controllers\Admin\PropertyController::class, 'update'])->name('admin.properties.update');
    Route::post('/admin/properties/delete/{id}', [App\Http\Controllers\Admin\PropertyController::class, 'destroy'])->name('admin.properties.delete');
    Route::post('/admin/properties/status/{id}', [App\Http\Controllers\Admin\PropertyController::class, 'updateStatus'])->name('admin.properties.status');
    Route::get('/admin/lands', function() { return view('admin.lands'); });
    Route::get('/admin/rental-properties', function() { return view('admin.rental-properties'); });
    Route::get('/admin/rental-lands', function() { return view('admin.rental-lands'); });
    Route::get('/admin/sales-construction', function() { return view('admin.sales-construction'); });
    Route::get('/admin/rental-construction', function() { return view('admin.rental-construction'); });
    Route::get('/admin/blogs', function() { return view('admin.blogs'); });
    Route::get('/admin/contacts', function() { return view('admin.contacts'); });
    Route::post('/admin/properties/display/{id}', [App\Http\Controllers\Admin\PropertyController::class, 'toggleDisplay'])->name('admin.properties.display');
});

