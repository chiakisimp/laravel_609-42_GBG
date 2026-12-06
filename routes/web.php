<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\MoveController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function () {
    return view('hello', ['title' => 'Hello World!']);
});



Route::middleware('auth')->group(function () {
    Route::get('/game/create', [GameController::class, 'create']);
    Route::post('/game', [GameController::class, 'store']);

    Route::get('/game/edit/{id}', [GameController::class, 'edit']);
    Route::post('/game/update/{id}', [GameController::class, 'update']);

    Route::post('/game/delete/{id}', [GameController::class, 'destroy']);

    Route::get('/move/create', [MoveController::class, 'create']);
    Route::post('/move', [MoveController::class, 'store']);

    Route::get('/move/edit/{id}', [MoveController::class, 'edit']);
    Route::post('/move/update/{id}', [MoveController::class, 'update']);

    Route::post('/move/delete/{id}', [MoveController::class, 'destroy']);
});

Route::get('/game', [GameController::class, 'index']);
Route::get('/game/{id}', [GameController::class, 'show']);
Route::get('/user/{id}', [UserController::class, 'show']);
Route::get('/move', [MoveController::class, 'index']);

Route::get('/login', [LoginController::class, 'login'])
    ->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.authenticate');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
