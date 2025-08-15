<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/city',[CategoryController::class,'showCountries']);

Route::get('/product/{id}',[ProductController::class,'show']);
