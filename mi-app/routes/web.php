<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticlesController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HolaController;

Route::get('/', [Controller::class, 'index']);

Route::get('/articles', [ArticlesController::class, 'index'])->name("articles.index");
Route::get('/articles/create', [ArticlesController::class, 'create'])->name("articles.create");
Route::post('/articles', [ArticlesController::class, 'store'])->name("articles.store");
Route::get('/articles/{id}', [ArticlesController::class, 'show'])->name("articles.show");
Route::get('/articles/{id}/edit', [ArticlesController::class, 'edit'])->name("articles.edit");
Route::put('/articles/{id}', [ArticlesController::class, 'update'])->name("articles.update");
Route::delete('/articles/{id}', [ArticlesController::class, 'destroy'])->name("articles.destroy");
Route::post('/articles/crear', [ArticlesController::class, 'index'])->name("articles.crear");

Route::get('/hola', [HolaController::class, 'index']);

Route::get('/hola/{nombre}', [HolaController::class, 'show']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
