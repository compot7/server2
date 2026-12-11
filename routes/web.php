<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main.hello');
});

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