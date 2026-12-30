<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InitController;
use App\Http\Controllers\ProductsController;

/*Route::get('/', function () {
    return view('welcome');
});
Route::get('employees', [EmployeeController::class, 'index']);
Route::view('employees', 'employeepage'); 
Route::get('employees/{id}', [EmployeeController::class, 'show']);*/

Route::apiResource('/employees',EmployeeController::class);
//Route::get('/models', [InitController::class, 'allModels']);
//Route::get('/models', [InitController::class, 'allModels'])->name('init.allModels');
//Route::apiResource('/products', ProductsController::class);
//Route::get('/products', [ProductsController::class, 'index']);

// Web page routes
/*Route::get('/products-page', [ProductsController::class, 'page'])
    ->name('products.page');

Route::get('/products-page/create', [ProductsController::class, 'create'])
    ->name('products.create');

Route::post('/products-page', [ProductsController::class, 'save'])
    ->name('products.save');

Route::get('/products-page/{id}', [ProductsController::class, 'details'])
    ->name('products.details');

Route::delete('/products-page/{id}', [ProductsController::class, 'remove'])
    ->name('products.remove');*/