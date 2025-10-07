<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PhoneController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Category API Resource Routes
Route::apiResource('categories', CategoryController::class);

// Ruta personalizada para categorías activas con sus teléfonos
Route::get('categories-active', [CategoryController::class, 'active'])->name('categories.active');

// Phone API Resource Routes
Route::apiResource('phones', PhoneController::class);

// Endpoint para paginación cuando se necesite
Route::get('phones-paginated', [PhoneController::class, 'paginated'])->name('phones.paginated');

// Rutas adicionales para búsquedas específicas
Route::prefix('phones')->group(function () {
    Route::get('brand/{brand}', [PhoneController::class, 'index'])->name('phones.by-brand');
    Route::get('smartphones', [PhoneController::class, 'index'])->name('phones.smartphones');
    Route::get('price-range/{min}/{max?}', [PhoneController::class, 'index'])->name('phones.price-range');
});