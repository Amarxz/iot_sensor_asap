<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GasReadingController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Group route api gas readings
Route::prefix('gas-readings')->group(function () {
    Route::get('/', [GasReadingController::class, 'index']);
    Route::get('/{id}', [GasReadingController::class, 'show']);
    Route::post('/', [GasReadingController::class, 'store']);
    Route::put('/{id}', [GasReadingController::class, 'update']);
    Route::delete('/{id}', [GasReadingController::class, 'destroy']);
});
