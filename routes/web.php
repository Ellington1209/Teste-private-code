<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/recipes');

Route::resource('recipes', RecipeController::class)
    ->only(['index', 'show']);

Route::middleware('auth')->group(function () {

    Route::resource('recipes', RecipeController::class)
        ->except(['index', 'show']);

    Route::post('/recipes/{recipe}/comments', [CommentController::class, 'store'])
        ->name('recipes.comments.store');

    Route::post('/recipes/{recipe}/ratings', [RatingController::class, 'store'])
        ->name('recipes.ratings.store');

    // Breeze profile (padrão)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
