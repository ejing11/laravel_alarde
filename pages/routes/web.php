<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return page('home');
});

Route::get('/', function () {
    return page('load');
});

Route::get('/', function () {
    return page('record');
});
