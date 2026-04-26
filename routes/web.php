<?php

use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForecastController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return view('login');
})->name('login');

// Register route disabled - User management hanya bisa dilakukan di admin
// Route::get('register', function () {
//     return view('register');
// });

Route::group(['middleware' => 'auth'], function () {

    // Routes accessible by all authenticated users
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('logout', [UserController::class, 'logout'])->name('logout');

    // Routes untuk Produk dan Penjualan - accessible by admin dan penjualan
    Route::group(['middleware' => 'role:admin,penjualan'], function () {
        Route::resource('produk', ProdukController::class);
        Route::post('produk/deleteAll/execute', [ProdukController::class, 'deleteAll'])->name('produk.deleteAll');

        // Import penjualan routes (must be before resource routes to avoid conflict)
        Route::get('penjualan/import/show', [PenjualanController::class, 'showImport'])->name('penjualan.showImport');
        Route::post('penjualan/import/preview', [PenjualanController::class, 'uploadPreview'])->name('penjualan.uploadPreview');
        Route::post('penjualan/import/save', [PenjualanController::class, 'saveImport'])->name('penjualan.saveImport');
        Route::get('penjualan/import/template', [PenjualanController::class, 'downloadTemplate'])->name('penjualan.downloadTemplate');

        Route::resource('penjualan', PenjualanController::class);
        Route::post('penjualan/deleteAll/execute', [PenjualanController::class, 'deleteAll'])->name('penjualan.deleteAll');
        Route::post('penjualan/syncPrices/execute', [PenjualanController::class, 'syncPrices'])->name('penjualan.syncPrices');
        Route::post('penjualan/destroyAggregated', [PenjualanController::class, 'destroyAggregated'])->name('penjualan.destroyAggregated');
        Route::get('penjualan/detail/show', [PenjualanController::class, 'showDetailAggregated'])->name('penjualan.showDetailAggregated');
        Route::put('penjualan/detail/{id}', [PenjualanController::class, 'updateDetail'])->name('penjualan.updateDetail');
        Route::delete('penjualan/detail/{id}', [PenjualanController::class, 'destroyDetail'])->name('penjualan.destroyDetail');
    });

    // Routes untuk Forecast - accessible by admin dan manager
    Route::group(['middleware' => 'role:admin,manager'], function () {
        Route::get('forecast', [ForecastController::class, 'index'])->name('forecast.index');
        Route::post('forecast/run', [ForecastController::class, 'runForecast'])->name('forecast.run');
        Route::post('forecast/export', [ForecastController::class, 'exportToExcel'])->name('forecast.export');
        Route::post('forecast/import', [ForecastController::class, 'importData'])->name('forecast.import');
        Route::get('forecast/history', [ForecastController::class, 'history'])->name('forecast.history');
    });

    // Routes accessible only by admin
    Route::group(['middleware' => 'role:admin'], function () {
        Route::resource('user', UserController::class)->except(['create', 'edit']);
        Route::get('status_user/{id}', [UserController::class, 'status']);

        // Routes untuk Laporan
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
        Route::post('laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');

        // Routes untuk Laporan Peramalan (hanya admin untuk sekarang)
        Route::get('forecast/laporan', [ForecastController::class, 'laporan'])->name('forecast.laporan');
        Route::post('forecast/laporan-export-excel', [ForecastController::class, 'exportLaporanExcel'])->name('forecast.laporan-export-excel');
        Route::post('forecast/laporan-export-pdf', [ForecastController::class, 'exportLaporanPdf'])->name('forecast.laporan-export-pdf');
    });

    // Routes untuk Pemilik Toko
    Route::group(['middleware' => 'role:pemilik_toko'], function () {
        Route::get('laporan-penjualan', [LaporanController::class, 'laporanPemilik'])->name('pemilik.laporan-penjualan');
        Route::get('laporan-penjualan/export', [LaporanController::class, 'exportPemilik'])->name('pemilik.laporan-penjualan-export');
        Route::post('laporan-penjualan/export-pdf', [LaporanController::class, 'exportPemilikPdf'])->name('pemilik.laporan-penjualan-export-pdf');
        Route::get('laporan-peramalan', [ForecastController::class, 'laporanPemilik'])->name('pemilik.laporan-peramalan');
        Route::post('laporan-peramalan/export-excel', [ForecastController::class, 'exportLaporanExcel'])->name('pemilik.laporan-peramalan-export-excel');
        Route::post('laporan-peramalan/export-pdf', [ForecastController::class, 'exportLaporanPdf'])->name('pemilik.laporan-peramalan-export-pdf');
    });
});

Route::post('login', [UserController::class, 'login']);
// Route::post('register', [UserController::class, 'register'])->name('register');
// Register hanya bisa dilakukan melalui admin (kelola user)

// Rute untuk menampilkan view petunjuk import
Route::get('import/instructions', function () {
    return view('import_instructions');
})->name('import.instructions');
