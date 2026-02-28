<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ClientController;


Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/category',[CategoryController::class,'index']);
    Route::post('/category',[CategoryController::class,'store']);
    Route::patch('/category/{category}',[CategoryController::class,'update']);
    Route::delete('/category/{category}',[CategoryController::class,'destroy']);
    Route::patch('/category/{category}/restore',[CategoryController::class,'restore']);
    Route::delete('/category/{category}/force',[CategoryController::class,'forceDelete']);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/room',[RoomController::class,'index']);
    Route::post('/room',[RoomController::class,'store']);
    Route::patch('/room/{room}',[RoomController::class,'update']);
    Route::delete('/room/{room}',[RoomController::class,'destroy']);
    Route::patch('/room/{room}/restore',[RoomController::class,'restore']);
    Route::delete('/room/{room}/force',[RoomController::class,'forceDelete']);
}); 

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/client',[ClientController::class,'index']);
    Route::post('/client',[ClientController::class,'store']);
    Route::patch('/client/{client}',[ClientController::class,'update']);
    Route::delete('/client/{client}',[ClientController::class,'destroy']);
    Route::patch('/client/{client}/restore',[ClientController::class,'restore']);
    Route::delete('/client/{client}/force',[ClientController::class,'forceDelete']);
});