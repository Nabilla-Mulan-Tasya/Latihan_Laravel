<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('nama/', function () {
    return view("Hello, My Name is Mulan");
});
