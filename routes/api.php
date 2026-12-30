<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PostController; 

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Route::get('/products', [Productscontroller::class, 'index']);
    
//TO SEE ALL PRODUCTS IN POSTMAN USE THIS URL: http://127.0.0.1:8000/api/products
Route::apiResource('employees', Employeecontroller::class);
Route::apiResource('orders', OrderController::class);
//Route::apiResource('products', Productscontroller::class);
Route::apiResource('posts', PostController::class);

// Additional routes for products------------------------------- this not want use app
// GET
/*Route::get('/products', fn () => response()->json([
    'message' => 'All Products',
]));

// POST
Route::post('/products', fn () => response()->json([
    'message' => 'Product Created',
], 201));

// GET Single Product
Route::get('/products/{id}', fn (string $id) => response()->json([
    'id' => $id,
    'message' => 'Product Details',
]));

// PUT
Route::put('/products/{id}', fn (string $id) => response()->json([
    'id' => $id,
    'message' => 'Product Updated',
]));

// PATCH
Route::patch('/products/{id}', fn (string $id) => response()->json([
    'id' => $id,
    'message' => 'Product Partially Updated',
]));

// DELETE
Route::delete('/products/{id}', fn (string $id) => response()->json([
    'id' => $id,
    'message' => 'Product Deleted',
]));*/

//--  important note: if you want to use this route you must comment out the Route::apiResource('products', productscontroller::class); line above because it will cause a conflict with the routes defined in the apiResource method. The apiResource method automatically generates routes for all the CRUD operations (index, store, show, update, destroy) for the products resource, so if you define additional routes for the same resource, it will cause a conflict and result in an error.
//GET
/*Route::get('/employees', function () {
    return response()->json([
        'message' => 'All Employees',
    ]);
});*/
