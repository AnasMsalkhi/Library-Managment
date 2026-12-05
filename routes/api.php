<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/books', [BookController::class, 'getAvailableBooks']);
    Route::get('/book', [BookController::class, 'availableBooks']);
    Route::post("/User/Loans", [UserController::class, 'loans'])->middleware("Auth_user");
    Route::post("/Book/Store", [BookController::class, 'store'])->middleware("Auth_admin");
    Route::get("/booksbycategories", [BookController::class, 'getBooksByCategories']);
    Route::get("/bookbyname", [BookController::class, 'getBookByName']);
});

Route::post("/User/Register", [UserController::class, "register"]);
Route::post('/user/login', [UserController::class, 'login']);
Route::post('/user/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');
