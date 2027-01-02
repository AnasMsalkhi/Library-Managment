<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/books', [BookController::class, 'getAvailableBooks']);
    Route::get('/book', [BookController::class, 'availableBooks']);
    Route::post("/Book/Store", [BookController::class, 'store'])->middleware("Auth_admin");
    Route::put("/Book/update/{id}", [BookController::class, 'update'])->middleware("Auth_admin");
    
    Route::get("/booksbycategories", [BookController::class, 'getBooksByCategories']);
    Route::get("/bookbyname", [BookController::class, 'getBookByName']);
    
    Route::post('/StoreOrder', [OrderController::class, 'storeOrder'])->middleware("Auth_user");
    Route::get('/my-orders', [UserController::class, 'myOrders'])->middleware("Auth_user");
    Route::get('/orders', [UserController::class, 'allOrders'])->middleware("Auth_admin");
    Route::put('/order/{id}', [OrderController::class, 'updateOrderStatus'])->middleware("Auth_admin");
    Route::put('/order/{id}/payment', [OrderController::class, 'updatePaymentStatus'])->middleware("Auth_admin");

    Route::post('/favoriets/add/{id}', [UserController::class, 'Addtofavoriets'])->middleware("Auth_user");
    Route::delete('/favoriets/remove/{id}', [UserController::class, 'removefromfavoriets'])->middleware("Auth_user");
    Route::get('/favoriets', [UserController::class, 'getfavorietbook'])->middleware("Auth_user");
});

Route::post("/User/Register", [UserController::class, "register"]);
Route::post('/user/login', [UserController::class, 'login']);
Route::post('/user/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');