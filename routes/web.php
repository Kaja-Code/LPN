<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminJwtMiddleware;

Route::get('/', function () {
    return view('welcome');
});
// use App\Http\Controllers\User\HomeController;

// Route::get('/', [HomeController::class, 'index']);
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\LandController;
use App\Http\Controllers\Admin\ConstructionController;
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
    Route::get('/admin/lands', [App\Http\Controllers\Admin\LandController::class, 'index'])->name('admin.lands.index');
    Route::get('/admin/lands/add', [App\Http\Controllers\Admin\LandController::class, 'create'])->name('admin.lands.add');
    Route::post('/admin/lands/store', [App\Http\Controllers\Admin\LandController::class, 'store'])->name('admin.lands.store');
    Route::get('/admin/lands/{id}', [App\Http\Controllers\Admin\LandController::class, 'show'])->name('admin.lands.show');
    Route::get('/admin/lands/{id}/edit', [App\Http\Controllers\Admin\LandController::class, 'edit'])->name('admin.lands.edit');
    Route::post('/admin/lands/update/{id}', [App\Http\Controllers\Admin\LandController::class, 'update'])->name('admin.lands.update');
    Route::post('/admin/lands/delete/{id}', [App\Http\Controllers\Admin\LandController::class, 'destroy'])->name('admin.lands.delete');
    Route::post('/admin/lands/status/{id}', [App\Http\Controllers\Admin\LandController::class, 'updateStatus'])->name('admin.lands.status');
    Route::post('/admin/lands/display/{id}', [App\Http\Controllers\Admin\LandController::class, 'toggleDisplay'])->name('admin.lands.display');

    // Sales Construction Routes
    Route::get('/admin/sales-construction', [ConstructionController::class, 'index'])->name('admin.constructions.index');
    Route::get('/admin/sales-construction/add', [ConstructionController::class, 'create'])->name('admin.constructions.add');
    Route::post('/admin/sales-construction/store', [ConstructionController::class, 'store'])->name('admin.constructions.store');
    Route::get('/admin/sales-construction/show/{id}', [ConstructionController::class, 'show'])->name('admin.constructions.show');
    Route::get('/admin/sales-construction/edit/{id}', [ConstructionController::class, 'edit'])->name('admin.constructions.edit');
    Route::post('/admin/sales-construction/update/{id}', [ConstructionController::class, 'update'])->name('admin.constructions.update');
    Route::post('/admin/sales-construction/delete/{id}', [ConstructionController::class, 'destroy'])->name('admin.constructions.delete');
    Route::post('/admin/sales-construction/status/{id}', [ConstructionController::class, 'updateStatus'])->name('admin.constructions.status');
    Route::post('/admin/sales-construction/display/{id}', [ConstructionController::class, 'toggleDisplay'])->name('admin.constructions.display');

    Route::get('/admin/rental-properties', function() { return view('admin.rental-properties'); });
    Route::get('/admin/rental-lands', function() { return view('admin.rental-lands'); });
    Route::get('/admin/rental-construction', function() { return view('admin.rental-construction'); });
    Route::get('/admin/blogs', function() { return view('admin.blogs'); });
    Route::get('/admin/contacts', function() { return view('admin.contacts'); });
    Route::post('/admin/properties/display/{id}', [App\Http\Controllers\Admin\PropertyController::class, 'toggleDisplay'])->name('admin.properties.display');
});

