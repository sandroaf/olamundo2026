<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SobreController;

Route::get('/sobre', [SobreController::class, 'sobre']);

Route::resource('/contato', ContatoController::class);

Route::resource('/', HomeController::class);
