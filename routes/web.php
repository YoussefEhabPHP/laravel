<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('employees', [EmployeeController::class, 'index']);
Route::view('employees', 'employeepage'); 
Route::get('employees/{id}', [EmployeeController::class, 'show']);