<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MessagePrivateController;
use App\Http\Controllers\SpaceController;

Route::post("/register", [AuthController::class, "register"]);
Route::post("/login", [AuthController::class, "login"]);
Route::get("/login", fn() => response()->json(['message' => 'Unauthenticated.'], 401))->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/verifyEmail',[AuthController::class, "verifyEmail"]);
    Route::post('/verifyId',[AuthController::class, "verifyId"]);
    Route::get('/me',[AuthController::class, "me"]);
    Route::get('conversations', [ConversationController::class, "show"]);
    Route::get('/chat/{id}', [ConversationController::class,'chat']);
    Route::post('/sendMessage', [MessageController::class,'store']);
    Route::get('/privateConversations', [MessagePrivateController::class, 'index']);
    Route::get('/privateChat/{id}', [MessagePrivateController::class, 'show']);
    Route::post('/messagePrivateSend', [MessagePrivateController::class,'store']);
    Route::get('/{id}/spaces', [SpaceController::class,'show']);
    Route::get('/{conversation_id}/space/{id}', [SpaceController::class,'index']);
    Route::post('/createSpace', [SpaceController::class,'store']);
    Route::post('/demandSpace', [SpaceController::class,'demand']);
    Route::post('/logout',[AuthController::class, "logout"]);
});