<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\CultivarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum'); */

// Criação de todas as rotas da api, individualmente
//Route::get('/users',[UserController::class, 'index']);
//Route::post('/users',[UserController::class, 'store']);

// Criação de todas as rotas usando apenas a linha abaixo
// ...e para verificar se criou: php artisan route:list
//Route::apiResource('/users', UserController::class);
//Route::apiResource('/cultivares', CultivarController::class);
//Route::put('/users/{id}/inactive', [UserController::class, 'inactive']);

Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::put('/users/{id}/inactive', [UserController::class, 'inactive']);

Route::get('/cultivares', [CultivarController::class, 'index']);
Route::post('/cultivares', [CultivarController::class, 'store']);
Route::put('/cultivares/{id}', [CultivarController::class, 'update']);
Route::put('/cultivares/{id}/inactive', [CultivarController::class, 'inactive']);

Route::get('/cep/{cep}', function ($cep) {
    // Remove tudo que não for número
    $cep = preg_replace('/\D/', '', $cep);

    echo($cep);
    if (strlen($cep) !== 8) {
        return response()->json(['error' => 'CEP inválido'], 400);
    }

    // Consulta o ViaCEP
    $response = Http::get("https://viacep.com.br/ws/{$cep}/json/");

    if ($response->failed()) {
        return response()->json(['error' => 'Erro ao consultar ViaCEP'], 500);
    }

    return $response->json();
});
