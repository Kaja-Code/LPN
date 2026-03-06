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
use App\Http\Controllers\Admin\BlogController;
// Admin Routes
Route::get('/admin', function () {
    return view('admin.login');
});

Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware([AdminJwtMiddleware::class])->group(function() {
    Route::get('/admin/dashboard', function() { 
        $salesProperties = \App\Models\Property::count();
        $salesLands = \App\Models\Land::count();
        $rentalProperties = \App\Models\RentalProperty::count();
        $rentalLands = \App\Models\RentalLand::count();
        $constructions = \App\Models\Construction::count();

        return view('admin.dashboard', compact(
            'salesProperties', 
            'salesLands', 
            'rentalProperties', 
            'rentalLands', 
            'constructions'
        )); 
    })->name('admin.dashboard');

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

    // Rental Properties Routes
    Route::get('/admin/rental-properties', [App\Http\Controllers\Admin\RentalPropertyController::class, 'index'])->name('admin.rental-properties.index');
    Route::get('/admin/rental-properties/add', [App\Http\Controllers\Admin\RentalPropertyController::class, 'create'])->name('admin.rental-properties.add');
    Route::post('/admin/rental-properties/store', [App\Http\Controllers\Admin\RentalPropertyController::class, 'store'])->name('admin.rental-properties.store');
    Route::get('/admin/rental-properties/{id}', [App\Http\Controllers\Admin\RentalPropertyController::class, 'show'])->name('admin.rental-properties.show');
    Route::get('/admin/rental-properties/{id}/edit', [App\Http\Controllers\Admin\RentalPropertyController::class, 'edit'])->name('admin.rental-properties.edit');
    Route::post('/admin/rental-properties/update/{id}', [App\Http\Controllers\Admin\RentalPropertyController::class, 'update'])->name('admin.rental-properties.update');
    Route::post('/admin/rental-properties/delete/{id}', [App\Http\Controllers\Admin\RentalPropertyController::class, 'destroy'])->name('admin.rental-properties.delete');
    Route::post('/admin/rental-properties/status/{id}', [App\Http\Controllers\Admin\RentalPropertyController::class, 'updateStatus'])->name('admin.rental-properties.status');
    Route::post('/admin/rental-properties/display/{id}', [App\Http\Controllers\Admin\RentalPropertyController::class, 'toggleDisplay'])->name('admin.rental-properties.display');
    // Rental Lands Routes
    Route::get('/admin/rental-lands', [App\Http\Controllers\Admin\RentalLandController::class, 'index'])->name('admin.rental-lands.index');
    Route::get('/admin/rental-lands/add', [App\Http\Controllers\Admin\RentalLandController::class, 'create'])->name('admin.rental-lands.add');
    Route::post('/admin/rental-lands/store', [App\Http\Controllers\Admin\RentalLandController::class, 'store'])->name('admin.rental-lands.store');
    Route::get('/admin/rental-lands/{id}', [App\Http\Controllers\Admin\RentalLandController::class, 'show'])->name('admin.rental-lands.show');
    Route::get('/admin/rental-lands/{id}/edit', [App\Http\Controllers\Admin\RentalLandController::class, 'edit'])->name('admin.rental-lands.edit');
    Route::post('/admin/rental-lands/update/{id}', [App\Http\Controllers\Admin\RentalLandController::class, 'update'])->name('admin.rental-lands.update');
    Route::post('/admin/rental-lands/delete/{id}', [App\Http\Controllers\Admin\RentalLandController::class, 'destroy'])->name('admin.rental-lands.delete');
    Route::post('/admin/rental-lands/status/{id}', [App\Http\Controllers\Admin\RentalLandController::class, 'updateStatus'])->name('admin.rental-lands.status');
    Route::post('/admin/rental-lands/display/{id}', [App\Http\Controllers\Admin\RentalLandController::class, 'toggleDisplay'])->name('admin.rental-lands.display');
    Route::get('/admin/rental-construction', function() { return view('admin.constructions.rental-construction'); });
    Route::get('/admin/blogs', [BlogController::class, 'index'])->name('admin.blogs.index');
    Route::get('/admin/blogs/add', [BlogController::class, 'create'])->name('admin.blogs.add');
    Route::post('/admin/blogs/store', [BlogController::class, 'store'])->name('admin.blogs.store');
    Route::get('/admin/blogs/{id}', [BlogController::class, 'show'])->name('admin.blogs.show');
    Route::get('/admin/blogs/{id}/edit', [BlogController::class, 'edit'])->name('admin.blogs.edit');
    Route::post('/admin/blogs/update/{id}', [BlogController::class, 'update'])->name('admin.blogs.update');
    Route::post('/admin/blogs/delete/{id}', [BlogController::class, 'destroy'])->name('admin.blogs.delete');
    Route::post('/admin/blogs/status/{id}', [BlogController::class, 'toggleDisplay'])->name('admin.blogs.status');
    
    Route::get('/admin/contacts', function() { return view('admin.contacts'); });
    Route::post('/admin/properties/display/{id}', [App\Http\Controllers\Admin\PropertyController::class, 'toggleDisplay'])->name('admin.properties.display');
});

