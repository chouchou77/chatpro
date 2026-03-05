<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

route::post("/register", [AuthController::class, "register"]);
route::post("/login", [AuthController::class, "login"]);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/verifyEmail',[AuthController::class, "verifyEmail"]);
    Route::post('/verifyId',[AuthController::class, "verifyId"]);
    Route::post('/logout',[AuthController::class, "logout"]);
});
