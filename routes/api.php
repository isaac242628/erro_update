<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarrosController;

Route::post('/Carros', [CarrosController::class, 'store']);
Route::get('/Carros', [CarrosController::class, 'index']);
Route::get('/Carros/{id}', [CarrosController::class, 'show']);
Route::put('/Carros/{id}', [CarrosController::class, 'update']);
Route::delete('/Carros/delete/{id}', [CarrosController::class, 'destroy']);

 