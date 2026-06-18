<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GatewayController;

// Public Endpoints
Route::get('/', [GatewayController::class, 'index'])->name('index');
Route::get('/catalog', [GatewayController::class, 'catalog'])->name('catalog');
Route::get('/catalog/{id}', [GatewayController::class, 'detail'])->name('detail');

// Authentication Endpoints
Route::get('/login', [GatewayController::class, 'loginForm'])->name('login');
Route::post('/login', [GatewayController::class, 'login'])->name('login.post');
Route::get('/logout', [GatewayController::class, 'logout'])->name('logout');

// Admin Endpoints
Route::middleware(['gateway.auth:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [GatewayController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::post('/menus', [GatewayController::class, 'adminCreateMenu'])->name('admin.menus.create');
    Route::put('/menus/{id}', [GatewayController::class, 'adminUpdateMenu'])->name('admin.menus.update');
    Route::delete('/menus/{id}', [GatewayController::class, 'adminDeleteMenu'])->name('admin.menus.delete');
});

// Chef / Staff Endpoints
Route::middleware(['gateway.auth:chef_staff,admin'])->prefix('chef')->group(function () {
    Route::get('/recipes', [GatewayController::class, 'chefRecipes'])->name('chef.recipes');
    Route::post('/recipes', [GatewayController::class, 'chefSaveRecipe'])->name('chef.recipes.save');
    Route::delete('/recipes/{id}', [GatewayController::class, 'chefDeleteRecipe'])->name('chef.recipes.delete');
});

