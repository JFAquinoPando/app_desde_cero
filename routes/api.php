<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MunicipalAreaController;
use App\Http\Controllers\MunicipalityController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportRouteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('categories', CategoryController::class);
Route::apiResource('municipalities', MunicipalityController::class);
Route::apiResource('municipal-areas', MunicipalAreaController::class);
Route::apiResource('reports', ReportController::class);
Route::apiResource('report-routes', ReportRouteController::class);
