<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/user',[ UserController::class,'login']);
Route::post('/user',[ UserController::class,'logout'])->middleware('auth:sanctum');
Route::get('/books',[ BookController::class,'getAvailableBooks'])->middleware('auth:sanctum');
Route::get('/book',[ BookController::class,'availableBook'])->middleware('auth:sanctum');
