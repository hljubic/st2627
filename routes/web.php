<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pozdrav', function () {
    return 'Pozdrav iz moje Laravel aplikacije!';
});

Route::get('/pozdrav/{ime}', function (string $ime) {
    return 'Pozdravljen, ' . e($ime) . '!';
});
