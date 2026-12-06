<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\MoveController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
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

    Route::get('/game/{gameId}/move/create', [MoveController::class, 'create']);
    Route::post('/game/{gameId}/move', [MoveController::class, 'store']);

    Route::get('/game/{gameId}/move/{moveId}/edit', [MoveController::class, 'edit']);
    Route::post('/game/{gameId}/move/{moveId}/update', [MoveController::class, 'update']);

    Route::post('/game/{gameId}/move/{moveId}/delete', [MoveController::class, 'destroy']);

    Route::get('/profile', [UserController::class, 'profile'])
        ->name('profile');

    Route::post('/game/{id}/favorite', [UserController::class, 'toggleFavorite'])
        ->name('game.favorite');
});

Route::get('/game', [GameController::class, 'index']);
Route::get('/game/{id}', [GameController::class, 'show']);
Route::get('/user/{id}', [UserController::class, 'show']);
Route::get('/move', [MoveController::class, 'index']);

Route::get('/login', [LoginController::class, 'login'])
    ->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.authenticate');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
