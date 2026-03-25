<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EtudiantController;
use App\Http\Controllers\Api\V1\CoursController;

Route::prefix('v1')->group(function () {

    // Routes publiques (auth)
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login',    [AuthController::class, 'login']);
    });

    // Routes protégées par token
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me',      [AuthController::class, 'me']);

        // CRUD Étudiants
        Route::get('/etudiants',          [EtudiantController::class, 'index']);
        Route::post('/etudiants',         [EtudiantController::class, 'store']);
        Route::get('/etudiants/{id}',     [EtudiantController::class, 'show']);
        Route::put('/etudiants/{id}',     [EtudiantController::class, 'update']);
        Route::patch('/etudiants/{id}',   [EtudiantController::class, 'update']);
        Route::delete('/etudiants/{id}',  [EtudiantController::class, 'destroy']);

        // Many-to-Many
        Route::post('/etudiants/{id}/cours/attach', [EtudiantController::class, 'attach']);
        Route::post('/etudiants/{id}/cours/detach', [EtudiantController::class, 'detach']);
        Route::post('/etudiants/{id}/cours/sync',   [EtudiantController::class, 'sync']);

        // CRUD Cours
        Route::get('/cours',         [CoursController::class, 'index']);
        Route::post('/cours',        [CoursController::class, 'store']);
        Route::get('/cours/{id}',    [CoursController::class, 'show']);
        Route::put('/cours/{id}',    [CoursController::class, 'update']);
        Route::patch('/cours/{id}',  [CoursController::class, 'update']);
        Route::delete('/cours/{id}', [CoursController::class, 'destroy']);

    });

});