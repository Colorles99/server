<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::post('/login', [AuthController::class, 'login']);
Route::apiResources([
    'companies' => CompanyController::class,
    'languages' => LanguageController::class,
    'products' => ProductController::class,
    'customers' => CustomerController::class,
    'orders' => OrderController::class,
    'order-items' => OrderItemController::class,
]);

// Route::get('/test', function (Request $request) {
//     return response()->json([
//         'name' => 'Rochelle B. Castro',
//         'section' => 'BSCS601',
//         'fave_song' => 'This is me'
//     ]);
// });

Route::get('/customers/{uuid}/orders', [OrderController::class, 'customerOrders']);
Route::middleware('auth:sanctum')->group(function () {
    Route::delete('/logout', [AuthController::class, 'logout']);
});
