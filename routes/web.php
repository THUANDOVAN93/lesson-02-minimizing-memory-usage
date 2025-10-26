<?php

use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/', [PostsController::class, 'index']);

Route::get('/users', [UsersController::class, 'index']);

Route::get('/features', [\App\Http\Controllers\FeaturesController::class, 'index']);

