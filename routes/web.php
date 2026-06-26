<?php

use Illuminate\Support\Facades\Route;

// Koi bhi URL aaye, pehle welcome blade load hoga aur aage ka kaam Vue Router sambhalega
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');