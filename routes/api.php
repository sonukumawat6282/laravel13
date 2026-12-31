<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');




Route::middleware('auth:sanctum')->group(function () {
    Route::post('store', [App\Http\Controllers\UserController::class, 'Store'])->name('store');
    });

Route::apiResource('employees', EmployeeController::class);
Route::get('/employees', [EmployeeController::class, 'getEmployee']);