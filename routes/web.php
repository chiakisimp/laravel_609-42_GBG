<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\MoveController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function () {
    return view('hello', ['title' => 'Hello World!']);
});
Route::get('/game', [GameController::class, 'index']);
Route::get('/game/{id}', [GameController::class, 'show']);
Route::get('/user/{id}', [UserController::class, 'show']);
Route::get('/move', [MoveController::class, 'index']);
Route::get('/move/create', [MoveController::class, 'create']);
Route::post('/move', [MoveController::class, 'store']);
Route::get('/move/edit/{id}', [MoveController::class, 'edit']);
Route::post('/move/update/{id}', [MoveController::class, 'update']);
Route::post('/move/delete/{id}', [MoveController::class, 'destroy']);
