<?php

use App\Http\Controllers\EkskulController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/profile', function () {
    return view('profil');

});

Route::get('/galeri', function () {
    return view('galeri');

});

Route::get('/about', function () {
    return view('tentang');

});

Route::get('/ekskul', [EkskulController::class, 'index']);
