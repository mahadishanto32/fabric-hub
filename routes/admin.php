<?php

use App\Http\Controllers\AttributeController;
use App\Http\Controllers\AttributeOptionController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController as AdminCustomerController;
use App\Http\Controllers\FileManagerController;
use App\Http\Controllers\HomeSliderController;
use App\Http\Controllers\HomeSliderItemController;
use App\Http\Controllers\MarqueeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrderManageController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes (auth + admin middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard.index');
        })->name('dashboard.index');

        // Categories
        Route::controller(CategoryController::class)
            ->prefix('categories')
            ->name('categories.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{category}', 'show')->whereNumber('category')->name('show');
                Route::get('/{category}/edit', 'edit')->whereNumber('category')->name('edit');
                Route::put('/{category}', 'update')->whereNumber('category')->name('update');
                Route::delete('/{category}', 'destroy')->whereNumber('category')->name('destroy');
            });

        // File Managers
        Route::controller(FileManagerController::class)
            ->prefix('file-managers')
            ->name('file-managers.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{fileManager}', 'show')->whereNumber('fileManager')->name('show');
                Route::get('/{fileManager}/edit', 'edit')->whereNumber('fileManager')->name('edit');
                Route::put('/{fileManager}', 'update')->whereNumber('fileManager')->name('update');
                Route::delete('/{fileManager}', 'destroy')->whereNumber('fileManager')->name('destroy');
                Route::post('/upload', [FileManagerController::class, 'upload'])->name('upload');
                Route::post('/upload-multiple', 'uploadMultiple')->name('upload-multiple');
            });

        // Attributes
        Route::controller(AttributeController::class)
            ->prefix('attributes')
            ->name('attributes.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{attribute}/edit', 'edit')->name('edit');
                Route::put('/{attribute}', 'update')->name('update');
                Route::delete('/{attribute}', 'destroy')->name('destroy');
            });

        // Attribute Options
        Route::controller(AttributeOptionController::class)
            ->prefix('attribute-options')
            ->name('attribute-options.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{attributeOption}/edit', 'edit')->whereNumber('attributeOption')->name('edit');
                Route::put('/{attributeOption}', 'update')->whereNumber('attributeOption')->name('update');
                Route::delete('/{attributeOption}', 'destroy')->whereNumber('attributeOption')->name('destroy');
            });

        // Products
        Route::controller(ProductController::class)
            ->prefix('products')
            ->name('products.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::post('/editor-upload', 'editorUpload')->name('editor-upload');
                Route::get('/next-sku', 'nextSku')->name('next-sku');
                Route::get('/{product}', 'show')->whereNumber('product')->name('show');
                Route::get('/{product}/edit', 'edit')->whereNumber('product')->name('edit');
                Route::put('/{product}', 'update')->whereNumber('product')->name('update');
                Route::delete('/{product}', 'destroy')->whereNumber('product')->name('destroy');
            });

        // Materials
        Route::controller(MaterialController::class)
            ->prefix('materials')
            ->name('materials.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{material}/edit', 'edit')->whereNumber('material')->name('edit');
                Route::put('/{material}', 'update')->whereNumber('material')->name('update');
                Route::delete('/{material}', 'destroy')->whereNumber('material')->name('destroy');
            });

        // Customers
        Route::controller(AdminCustomerController::class)
            ->prefix('customers')
            ->name('customers.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{customer}', 'show')->whereNumber('customer')->name('show');
                Route::get('/{customer}/edit', 'edit')->whereNumber('customer')->name('edit');
                Route::put('/{customer}', 'update')->whereNumber('customer')->name('update');
                Route::delete('/{customer}', 'destroy')->whereNumber('customer')->name('destroy');
            });

        // Home Sliders
        Route::controller(HomeSliderController::class)
            ->prefix('home-sliders')
            ->name('home-sliders.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{homeSlider}', 'show')->whereNumber('homeSlider')->name('show');
                Route::get('/{homeSlider}/edit', 'edit')->whereNumber('homeSlider')->name('edit');
                Route::put('/{homeSlider}', 'update')->whereNumber('homeSlider')->name('update');
                Route::delete('/{homeSlider}', 'destroy')->whereNumber('homeSlider')->name('destroy');
            });

        // Home Slider Items (nested under a slider)
        Route::controller(HomeSliderItemController::class)
            ->prefix('home-sliders/{homeSlider}/items')
            ->whereNumber('homeSlider')
            ->name('home-slider-items.')
            ->group(function () {
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{item}/edit', 'edit')->whereNumber('item')->name('edit');
                Route::put('/{item}', 'update')->whereNumber('item')->name('update');
                Route::delete('/{item}', 'destroy')->whereNumber('item')->name('destroy');
            });

        // Orders
        Route::controller(OrderManageController::class)
            ->prefix('orders')
            ->name('orders.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{order}', 'show')->whereNumber('order')->name('show');
                Route::get('/{order}/edit', 'edit')->whereNumber('order')->name('edit');
                Route::put('/{order}', 'update')->whereNumber('order')->name('update');
                Route::delete('/{order}', 'destroy')->whereNumber('order')->name('destroy');
            });

        // Marquees
        Route::controller(MarqueeController::class)
            ->prefix('marquees')
            ->name('marquees.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{marquee}', 'show')->whereNumber('marquee')->name('show');
                Route::get('/{marquee}/edit', 'edit')->whereNumber('marquee')->name('edit');
                Route::put('/{marquee}', 'update')->whereNumber('marquee')->name('update');
                Route::delete('/{marquee}', 'destroy')->whereNumber('marquee')->name('destroy');
            });

        // Pages
        Route::controller(PagesController::class)
            ->prefix('pages')
            ->name('pages.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{page:id}', 'show')->whereNumber('page')->name('show');
                Route::get('/{page:id}/edit', 'edit')->whereNumber('page')->name('edit');
                Route::put('/{page:id}', 'update')->whereNumber('page')->name('update');
                Route::delete('/{page:id}', 'destroy')->whereNumber('page')->name('destroy');
            });

        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
