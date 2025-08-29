<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmpresaController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rutas para gestión de empresas
Route::prefix('empresas')->group(function () {
    Route::get('/', [EmpresaController::class, 'index']);
    Route::post('/', [EmpresaController::class, 'store']);
    Route::get('/{nit}', [EmpresaController::class, 'show']);
    Route::put('/{nit}', [EmpresaController::class, 'update']);
    Route::delete('/inactive', [EmpresaController::class, 'deleteInactive']);
});


