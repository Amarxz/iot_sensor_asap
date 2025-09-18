<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('index'); // Mengarahkan ke resources/views/index.blade.php
});
