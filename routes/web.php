<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAge;
use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\ArticleController;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/advisor/{age}/{interet?}', function ($age, $interet = null) {
    return view("show", compact('age', 'interet'));
})->middleware( CheckAge::class);

Route::get('/refuse', function () {
    return view("refuse");
});
Route::get('/Articles', [ArticleController::class, 'article']);

Route::get('/dashboard', function () {
 return view('layout.layout');
});
