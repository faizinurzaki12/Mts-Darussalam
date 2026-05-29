<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/profil', function() {
    return view('profil');
});
Route::get('/sdm', function() {
    return view('sdm');
});
Route::get('/seragam', function() {
    return view('seragam');
});

