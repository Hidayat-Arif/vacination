<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\SpotController;
use App\Http\Controllers\VaccinationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Authentication routes
Route::prefix('v1/auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Consultation routes
Route::prefix('v1/consultations')->group(function () {
    Route::post('/', [ConsultationController::class, 'requestConsultation']);
    Route::get('/', [ConsultationController::class, 'getConsultation']);
});

// Spot routes
Route::prefix('v1/spots')->group(function () {
    Route::get('/', [SpotController::class, 'getSpots']);
    Route::get('/{spot_id}', [SpotController::class, 'getSpotDetail']);
});

// Vaccination routes
Route::prefix('v1/vaccinations')->group(function () {
    Route::post('/', [VaccinationController::class, 'registerVaccination']);
    Route::get('/', [VaccinationController::class, 'getVaccinations']);
});
