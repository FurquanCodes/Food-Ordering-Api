<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;

Route::get('/foods', [FoodController::class, 'index']);
Route::post('/foods', [FoodController::class, 'store']);
Route::delete('/foods/{id}', [FoodController::class, 'destroy']);
Route::put('/foods/{id}', [FoodController::class, 'update']);