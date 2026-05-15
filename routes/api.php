<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BiayaOperasionalController;
use App\Http\Controllers\ForecastPenjualanController;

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


Route::get('/product_unit/{productId}', [SupplierController::class, 'getProductUnits']);
Route::get('/biaya-operasional', [BiayaOperasionalController::class, 'index']);
Route::get('/biaya-operasional/forecast/{forecastId}', [BiayaOperasionalController::class, 'getByForecast']);
Route::get('/forecast-penjualan/get-product-units/{menuId}', [ForecastPenjualanController::class, 'getProductUnits']);

