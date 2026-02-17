<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HypochloriteMeasurementController;
use App\Http\Controllers\MobileRepairReportController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SupplySourceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\WellController;
use App\Http\Controllers\WellMeasurementController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    return redirect()->route($request->user() ? 'dashboard' : 'login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('mobile-repair-reports/{mobileRepairReport}/print', [MobileRepairReportController::class, 'printable'])
        ->name('mobile-repair-reports.print');
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('roles', RoleController::class)->except(['show']);
    Route::resource('permissions', PermissionController::class)->except(['show']);
    Route::resource('vehicles', VehicleController::class)->except(['show']);
    Route::resource('mobile-repair-reports', MobileRepairReportController::class)->except(['show']);
    Route::get('reportes/produccion-agua', [ReportController::class, 'waterProduction'])
        ->name('reports.water-production')
        ->middleware('permission:well-measurements.view');
    Route::get('reportes/produccion-agua/print', [ReportController::class, 'waterProductionPrintable'])
        ->name('reports.water-production.print')
        ->middleware('permission:well-measurements.view');
    Route::get('reportes/hipoclorito', [ReportController::class, 'hypochlorite'])
        ->name('reports.hypochlorite')
        ->middleware('permission:hypochlorite-measurements.view');
    Route::get('reportes/hipoclorito/print', [ReportController::class, 'hypochloritePrintable'])
        ->name('reports.hypochlorite.print')
        ->middleware('permission:hypochlorite-measurements.view');

    Route::prefix('supply-sources')->name('supply-sources.')->controller(SupplySourceController::class)->group(function (): void {
        Route::get('/', 'index')->name('index')->middleware('permission:supply-sources.view');
        Route::get('create', 'create')->name('create')->middleware('permission:supply-sources.create');
        Route::post('/', 'store')->name('store')->middleware('permission:supply-sources.create');
        Route::get('{supply_source}/edit', 'edit')->name('edit')->middleware('permission:supply-sources.update');
        Route::patch('{supply_source}', 'update')->name('update')->middleware('permission:supply-sources.update');
        Route::delete('{supply_source}', 'destroy')->name('destroy')->middleware('permission:supply-sources.delete');
    });

    Route::prefix('wells')->name('wells.')->controller(WellController::class)->group(function (): void {
        Route::get('/', 'index')->name('index')->middleware('permission:wells.view');
        Route::get('create', 'create')->name('create')->middleware('permission:wells.create');
        Route::post('/', 'store')->name('store')->middleware('permission:wells.create');
        Route::get('{well}/edit', 'edit')->name('edit')->middleware('permission:wells.update');
        Route::patch('{well}', 'update')->name('update')->middleware('permission:wells.update');
        Route::delete('{well}', 'destroy')->name('destroy')->middleware('permission:wells.delete');
    });

    Route::prefix('well-measurements')->name('well-measurements.')->controller(WellMeasurementController::class)->group(function (): void {
        Route::get('/', 'index')->name('index')->middleware('permission:well-measurements.view');
        Route::get('create', 'create')->name('create')->middleware('permission:well-measurements.create');
        Route::post('/', 'store')->name('store')->middleware('permission:well-measurements.create');
        Route::get('{well_measurement}/edit', 'edit')->name('edit')->middleware('permission:well-measurements.update');
        Route::patch('{well_measurement}', 'update')->name('update')->middleware('permission:well-measurements.update');
        Route::delete('{well_measurement}', 'destroy')->name('destroy')->middleware('permission:well-measurements.delete');
    });

    Route::prefix('hypochlorite-measurements')->name('hypochlorite-measurements.')->controller(HypochloriteMeasurementController::class)->group(function (): void {
        Route::get('/', 'index')->name('index')->middleware('permission:hypochlorite-measurements.view');
        Route::get('create', 'create')->name('create')->middleware('permission:hypochlorite-measurements.create');
        Route::post('/', 'store')->name('store')->middleware('permission:hypochlorite-measurements.create');
        Route::get('{hypochlorite_measurement}/edit', 'edit')->name('edit')->middleware('permission:hypochlorite-measurements.update');
        Route::patch('{hypochlorite_measurement}', 'update')->name('update')->middleware('permission:hypochlorite-measurements.update');
        Route::delete('{hypochlorite_measurement}', 'destroy')->name('destroy')->middleware('permission:hypochlorite-measurements.delete');
    });
});

require __DIR__.'/settings.php';
