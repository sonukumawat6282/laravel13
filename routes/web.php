<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
// Route::get('/', function () {
//     return view('welcome');
// });

// Route::post('upload', [App\Http\Controllers\FileUploadController::class, 'upload'])->name('upload');
// Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index')->middleware('checkage');
// Route::get('/create-employees', [EmployeeController::class, 'create'])->name('employees.create');
// Route::post('/store-employees', [EmployeeController::class, 'store'])->name('employees.store');


Route::get('/vue-test', function () {
    return view('welcome');
});
Route::view('/{any?}', 'welcome')->where('any', '.*');