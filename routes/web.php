<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\PagamentoController;

Route::resource('tutores', TutorController::class);
Route::resource('animais', AnimalController::class);
Route::resource('consultas', ConsultaController::class);
Route::resource('pagamentos', PagamentoController::class);
