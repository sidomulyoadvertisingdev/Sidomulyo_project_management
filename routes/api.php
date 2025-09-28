<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeliveryNoteController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini kita daftarkan route API yang dipakai AJAX/Fetch dari Blade.
|
*/

// API untuk ambil produk dari project tertentu
Route::middleware('auth:sanctum')->get('/projects/{project}/items', 
    [DeliveryNoteController::class, 'getProjectItems']
);
