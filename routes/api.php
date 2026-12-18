<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/books', [BookController::class, 'getAvailableBooks']);
    Route::get('/book', [BookController::class, 'availableBooks']);
    Route::post("/Book/Store", [BookController::class, 'store'])->middleware("Auth_admin");
    Route::get("/booksbycategories", [BookController::class, 'getBooksByCategories']);
    Route::get("/bookbyname", [BookController::class, 'getBookByName']);

    Route::post('/StoreOrder', [OrderController::class, 'storeOrder'])->middleware("Auth_user");
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->middleware("Auth_user");
    Route::get('/orders', [OrderController::class, 'allOrders'])->middleware("Auth_admin");
    Route::put('/orders/{id}/status', [OrderController::class, 'updateOrderStatus'])->middleware("Auth_admin");
});


Route::post("/User/Register", [UserController::class, "register"]);
Route::post('/user/login', [UserController::class, 'login']);
Route::post('/user/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');