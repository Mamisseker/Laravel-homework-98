<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/books/filter', [BookController::class, 'filter']);
Route::get('/books/average-price', [BookController::class, 'averagePrice']);
Route::get('/products', [ProductController::class, 'index']);
