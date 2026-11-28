<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post("/Book/Store", [BookController::class, "store"])->middleware("Auth_admin");

Route::post("/User/Register", [UserController::class, "register"]);
