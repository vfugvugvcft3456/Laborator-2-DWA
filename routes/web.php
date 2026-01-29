<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Exercițiul 1: /test
Route::get('/test', function () {
    return 'Salut Laravel!';
});

// Exercițiul 2: /{dir}/test
Route::get('/{dir}/test', function ($dir) {
    return "Salut $dir!";
});

// Exercițiul 3: /user/show-{id}
Route::get('/user/show-{id}', function ($id) {
    return "Salut user $id!";
});
