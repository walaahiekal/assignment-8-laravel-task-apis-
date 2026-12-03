<?php

use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\ProductController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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


Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);
Route::post('logout',[AuthController::class,'logout'])->middleware('auth:sanctum');



Route::prefix('admin')->controller(BookController::class)->group(function(){
    Route::get('/books','index');
    Route::get('/categories/{id}/books', 'booksByCategory');
    Route::get('/books/search','search');

    Route::get('/books/{id}','show');

    Route::post('/books','store');
    Route::put('books/{id}','update');
    Route::delete('books/{id}','destroy');
})->middleware('auth:sanctum');


Route::prefix('admin')->controller(CategoryController::class)->group(function(){
    Route::get('/categories','index');
    Route::get('/categories/{id}','show');

    Route::post('/categories','store');
    Route::put('categories/{id}','update');
    Route::delete('categories/{id}','destroy');
})->middleware('auth:sanctum');
