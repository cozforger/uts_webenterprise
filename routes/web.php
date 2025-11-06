<?php

use Illuminate\Support\Facades\Route;

Route::get('/quiz', function () {
    return view('quizessay');
});

Route::get('/', function () {
    return view('p2');
});