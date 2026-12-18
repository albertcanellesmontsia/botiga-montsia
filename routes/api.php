<?php

use App\Http\Controllers\BotigaController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [BotigaController::class, 'health']);
Route::get('/productes', [BotigaController::class, 'productes']);
Route::get('/productes/{id}', [BotigaController::class, 'producte'])->whereNumber('id');
Route::post('/cistella', [BotigaController::class, 'cistella']);
Route::post('/factura', [BotigaController::class, 'factura']);
