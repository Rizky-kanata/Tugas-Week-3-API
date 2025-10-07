<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MealController;

Route::get('/', [MealController::class, 'index'])->name('meals.index');
Route::get('/meal/{id}', [MealController::class, 'show'])->name('meals.show');
