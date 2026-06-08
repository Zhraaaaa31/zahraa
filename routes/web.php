<?php

use App\Http\Controllers\WishController;
use Illuminate\Support\Facades\Route;

Route::get('/wish', [WishController::class, 'index']);
Route::get('/wish/create', [WishController::class, 'create']);
Route::post('/wish', [WishController::class, 'store']);
Route::get('/wish/{id}/edit', [WishController::class, 'edit']);
Route::put('/wish/{id}', [WishController::class, 'update']);
Route::delete('/wish/{id}', [WishController::class, 'destroy']);