<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Catalog\CatalogController;
use App\Http\Controllers\Circulation\CirculationController;
use App\Http\Controllers\Reports\ReportsController;
use App\Http\Controllers\Opac\OpacController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    // Add other admin routes here
});

Route::prefix('catalog')->name('catalog.')->group(function () {
    Route::get('/', [CatalogController::class, 'index'])->name('index');
    // Add other catalog routes here
});

Route::prefix('circ')->name('circ.')->group(function () {
    Route::get('/', [CirculationController::class, 'index'])->name('index');
    // Add other circulation routes here
});

Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportsController::class, 'index'])->name('index');
    // Add other reports routes here
});

Route::prefix('opac')->name('opac.')->group(function () {
    Route::get('/', [OpacController::class, 'index'])->name('index');
    // Add other OPAC routes here
});
