<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'app');

Route::view('/{any}', 'app')
    ->where('any', '^(?!api|up).*$');

Route::view('/{any}', 'app')
    ->where('any', '^(?!api|up).*$');
