<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ArticleController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::name('api.')->group(function () {
    // Авторизация и регистрация
    Route::post('/auth/registr', [AuthController::class, 'registration']);
    Route::post('/auth/authenticate', [AuthController::class, 'authenticate']);
    Route::get('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

    // Статьи (защищены Sanctum, просмотр статьи логируется посредником stat)
    Route::resource('article', ArticleController::class)
        ->except(['show'])
        ->middleware('auth:sanctum');
    Route::get('/article/{article}', [ArticleController::class, 'show'])
        ->name('article.show')
        ->middleware(['auth:sanctum', 'stat']);
});
