<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| IMPORT CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\Absensi\AttendanceController;
use App\Http\Controllers\Api\Absensi\WorkScheduleController;
use App\Http\Controllers\Api\Absensi\PelanggaranController;
use App\Http\Controllers\Api\Absensi\SuratPeringatanController;
use App\Http\Controllers\Api\Absensi\DashboardController;
use App\Http\Controllers\Api\Absensi\OvertimeController;


/*
|--------------------------------------------------------------------------
| PUBLIC AUTH ROUTES (NO TOKEN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);



/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES — TOKEN REQUIRED (AUTH:SANCTUM)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AUTH
    |--------------------------------------------------------------------------
    */
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);


    /*
    |--------------------------------------------------------------------------
    | ABSENSI
    |--------------------------------------------------------------------------
    */
    Route::post('/attendance/check-in',    [AttendanceController::class, 'checkIn']);
    Route::post('/attendance/check-out',   [AttendanceController::class, 'checkOut']);
    Route::post('/attendance/break-start', [AttendanceController::class, 'breakStart']);
    Route::post('/attendance/break-end',   [AttendanceController::class, 'breakEnd']);

    Route::get('/attendance/history',      [AttendanceController::class, 'history']);
    Route::get('/attendance/{id}',         [AttendanceController::class, 'show']);



    /*
    |--------------------------------------------------------------------------
    | WORK SCHEDULE (JADWAL KERJA)
    |--------------------------------------------------------------------------
    */
    Route::get('/me/work-schedule', [WorkScheduleController::class, 'mine']);

    // ADMIN FUNCTION
    Route::get('/work-schedules',         [WorkScheduleController::class, 'index']);
    Route::post('/work-schedules',        [WorkScheduleController::class, 'store']);
    Route::put('/work-schedules/{id}',    [WorkScheduleController::class, 'update']);
    Route::delete('/work-schedules/{id}', [WorkScheduleController::class, 'destroy']);



    /*
    |--------------------------------------------------------------------------
    | PELANGGARAN
    |--------------------------------------------------------------------------
    */
    Route::get('/violations',         [PelanggaranController::class, 'index']);
    Route::post('/violations',        [PelanggaranController::class, 'store']);
    Route::get('/violations/{id}',    [PelanggaranController::class, 'show']);
    Route::delete('/violations/{id}', [PelanggaranController::class, 'destroy']);



    /*
    |--------------------------------------------------------------------------
    | SURAT PERINGATAN (SP)
    |--------------------------------------------------------------------------
    */
    Route::get('/sp',         [SuratPeringatanController::class, 'index']);
    Route::post('/sp',        [SuratPeringatanController::class, 'store']);
    Route::get('/sp/{id}',    [SuratPeringatanController::class, 'show']);
    Route::delete('/sp/{id}', [SuratPeringatanController::class, 'destroy']);



    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard/stats',              [DashboardController::class, 'stats']);
    Route::get('/dashboard/recent-violations',  [DashboardController::class, 'recentViolations']);
    Route::get('/dashboard/recent-attendances', [DashboardController::class, 'recentAttendances']);
    Route::get('/dashboard/sp-due',             [DashboardController::class, 'spDue']);



    /*
    |--------------------------------------------------------------------------
    | OVERTIME (LEMBUR)
    |--------------------------------------------------------------------------
    */
    Route::post('/overtime',          [OvertimeController::class, 'store']);
    Route::get('/overtime/history',   [OvertimeController::class, 'index']);
    Route::get('/overtime/{id}',      [OvertimeController::class, 'show']);
});
