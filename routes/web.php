<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/users',[UserController::class, 'index'] );
Route::get('/users/edit/{id}',[UserController::class, 'edit'] );
Route::get('/users/edit/{id}',[UserController::class, 'edit'] );
Route::get( '/users/create', [ UserController::class, 'create' ] );

Route::post('/users',[UserController::class, 'store'] );

Route::put('/users/update/{id}',[UserController::class, 'update'] );

Route::delete('/users/{id}',[UserController::class, 'destroy'] );