<?php

// routes/api.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ThirdController;

use Illuminate\Support\Facades\DB;

Route::get('/db-test', function () {
    try {
        // Ejecuta una consulta simple
        DB::connection()->getPdo();
        return response()->json(['success' => true, 'message' => 'Conexión a la base de datos exitosa ✅']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
});


Route::prefix('v1')->group(function () {
    // Auth (público)
    
    Route::post('/auth/login', [AuthController::class, 'login']);      // obtiene token
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);  // rota token

    // Protegido por JWT + rate limit + headers de seguridad
    //Route::middleware(['auth:api', 'throttle:60,1', 'secure.headers'])->group(function () {
    Route::middleware(['auth:api', 'throttle:60,1'])->group(function () {

        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        // Business (GET cacheable)
        Route::get('/businesses', [BusinessController::class, 'getBusinesses']);     // lista
        Route::get('/businesses/{id}', [BusinessController::class, 'getDataBusiness']); // detalle por codigo
        Route::get('/business/{email}', [BusinessController::class, 'getBusiness']); // grupo de empresa por email

        // Users
        Route::get('/users/{email}/business/{business}', [UserController::class, 'getUser']); // datos de usuario

        // Thirds (CU dinámico + auxiliares)
        Route::post('/thirds/cu', [ThirdController::class, 'cu']);         // create/update dinámico --> Falta
        Route::get('/thirds/list/{opt}/{nitThree}', [ThirdController::class, 'getList']);
        Route::delete('/thirds/list/{opt}/{id}/{nitThree}', [ThirdController::class, 'deleteList']); //--> Falta
        Route::get('/thirds/{id}', [ThirdController::class, 'getThird']);
    });
});
