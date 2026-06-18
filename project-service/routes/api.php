<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RecipeController;

// Public Endpoints
Route::get('menus', [MenuController::class, 'index']);
Route::get('menus/{id}', [MenuController::class, 'show']);
Route::get('categories', [MenuController::class, 'categories']);

// Admin only Endpoints for Menus
Route::middleware(['role:admin'])->group(function () {
    Route::post('menus', [MenuController::class, 'store']);
    Route::put('menus/{id}', [MenuController::class, 'update']);
    Route::delete('menus/{id}', [MenuController::class, 'destroy']);
});

// Chef & Admin Endpoints for Recipes
Route::middleware(['role:chef_staff,admin'])->group(function () {
    Route::get('recipes', [RecipeController::class, 'index']);
    Route::get('recipes/menu/{menu_id}', [RecipeController::class, 'showByMenu']);
    Route::post('recipes', [RecipeController::class, 'store']);
});

// Admin only Endpoints for Recipes
Route::middleware(['role:admin'])->group(function () {
    Route::delete('recipes/{id}', [RecipeController::class, 'destroy']);
});
