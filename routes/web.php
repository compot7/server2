<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;

// Авторизация и регистрация
Route::get('/auth/signup', [AuthController::class, 'create']);
Route::post('/auth/registr', [AuthController::class, 'registration']);
Route::get('/auth/login', [AuthController::class, 'login'])->name('login');
Route::post('/auth/authenticate', [AuthController::class, 'authenticate']);
Route::get('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Модерация комментариев (только для модератора)
Route::get('/comment/moderation', [CommentController::class, 'moderation'])
    ->name('comment.moderation')
    ->middleware('auth:sanctum');
Route::patch('/comment/{comment}/accept', [CommentController::class, 'accept'])
    ->name('comment.accept')
    ->middleware('auth:sanctum');
Route::delete('/comment/{comment}/reject', [CommentController::class, 'reject'])
    ->name('comment.reject')
    ->middleware('auth:sanctum');

// Защищённые маршруты
Route::resource('article', ArticleController::class)
    ->except(['show'])
    ->middleware('auth:sanctum');
Route::get('/article/{article}', [ArticleController::class, 'show'])
    ->name('article.show')
    ->middleware(['auth:sanctum', 'stat']);

Route::resource('comment', CommentController::class)->middleware('auth:sanctum');

// Публичные маршруты
Route::get('/', [MainController::class, 'index']);
Route::get('/gallery/{img}', [MainController::class, 'show']);

Route::get('/about', function () {
    return view('main.about');
});

Route::get('/contacts', function () {
    $contact = [
        'name' => 'Московский Политех',
        'address' => 'ул. Большая Семёновская, д. 38',
        'phone' => '+7 (495) 223-05-23',
        'email' => 'info@mospolytech.ru',
    ];

    return view('main.contact', ['contact' => $contact]);
});
