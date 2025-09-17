<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home'); // Change 'home' to your main view name
});
