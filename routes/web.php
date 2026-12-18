<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;

Route::resource('article', ArticleController::class);
Route::resource('comment', CommentController::class);

Route::get('/signup', [AuthController::class, 'create']);
Route::post('/auth/login', [AuthController::class, 'signUp']);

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
