<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ViolationController;
use App\Http\Controllers\Api\V1\EmployeeWarningController;

Route::middleware('auth:sanctum')->group(function () {

    // ------------------------
    // VIOLATIONS
    // ------------------------
    Route::prefix('violations')->group(function () {

        Route::get('/', [ViolationController::class, 'index']);
        Route::post('/', [ViolationController::class, 'store']);
        Route::get('/{id}', [ViolationController::class, 'show']);
        Route::get('/counts/{employeeId}', [ViolationController::class, 'counts']);

    });

    // ------------------------
    // EMPLOYEE WARNINGS (SP)
    // ------------------------
     Route::prefix('warnings')->group(function () {

        Route::get('/', [EmployeeWarningController::class, 'index']);
        Route::post('/', [EmployeeWarningController::class, 'store']);
        Route::get('/{id}', [EmployeeWarningController::class, 'show']);
        Route::get('/employee/{employeeId}', [EmployeeWarningController::class, 'byEmployee']);

    });

});
