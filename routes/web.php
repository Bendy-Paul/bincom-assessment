<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PollingUnitResultsController;

Route::get('/', function () {
    return redirect()->route('polling-unit.index');
});

// Question 1: Individual Polling Unit Result
Route::get('/polling-units', [PollingUnitResultsController::class, 'index'])->name('polling-unit.index');

// Question 2: Summed Total Result for LGA
Route::get('/lga-total', [PollingUnitResultsController::class, 'lgaTotal'])->name('lga.total');

// Question 3: Store results for ALL parties for a new polling unit
Route::get('/polling-units/create', [PollingUnitResultsController::class, 'create'])->name('polling-unit.create');
Route::post('/polling-units', [PollingUnitResultsController::class, 'store'])->name('polling-unit.store');

// Chained combo box API routes
Route::get('/api/wards-by-lga/{lga_id}', [PollingUnitResultsController::class, 'getWardsByLga'])->name('api.wards.by.lga');
Route::get('/api/polling-units-by-lga/{lga_id}', [PollingUnitResultsController::class, 'getPollingUnitsByLga'])->name('api.pu.by.lga');
