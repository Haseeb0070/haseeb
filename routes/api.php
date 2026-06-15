<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login',[AuthController::class,'login']);
// Route::get('/products',[ProductController::class,'index']);
Route::get('/products',[ProductController::class,'bySearch']);

Route::get('/products/{category}',[ProductController::class,'byCategory']);

Route::middleware('auth:sanctum')->group(function(){
 Route::post('/products',[ProductController::class,'store']);
 Route::delete('/products/{id}',[ProductController::class,'destroy']);
 Route::post('/products/{id}', [ProductController::class, 'update']);

});

