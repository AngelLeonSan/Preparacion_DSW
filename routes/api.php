<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IncidenciaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Login: no necesita autenticación previa
Route::post('/login', [AuthController::class, 'login']);

// Logout: necesita un token válido
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');

Route::get('/incidencias', [IncidenciaController::class, 'index'])->middleware('auth:sanctum');