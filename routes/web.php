<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\UserController;

// login and registration routes
Route::get('/register', [UserController::class, 'registerPage'])->name('register');
Route::post('/register', [UserController::class, 'register'])->name('register.post');
Route::get('/login', [UserController::class, 'loginPage'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.post');

// Protected Routes
Route::middleware('auth')->group(function () {
    // views
    Route::get('/', [HomeController::class, 'home'])->name('home');
    Route::get('/game', [GameController::class, 'game'])->name('game');
    Route::get('/add-game', [GameController::class, 'addGame'])->name('game.add');
    Route::get('/edit-game/{id}', [GameController::class, 'editGame'])->name('game.edit');
    Route::get('/category', [CategoryController::class, 'category'])->name('category');
    Route::get('/add-category', [CategoryController::class, 'addCategory'])->name('category.add');
    Route::get('/about', [AboutController::class, 'about'])->name('about');

    // form submissions
    Route::post('/add-game-submit', [GameController::class, 'addGameSubmit'])->name('game.add-game-submit');
    Route::post('/add-category-submit', [CategoryController::class, 'addcategorySubmit'])->name('category.add-category-submit');
    Route::put('/edit-game-submit/{id}', [GameController::class, 'editGameSubmit'])->name('game.edit-game-submit');
    Route::delete('/delete-game/{id}', [GameController::class, 'deleteGame'])->name('game.delete');

    // logout
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
});
