<?php

use App\Http\Controllers\MensajeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::post('/guardar-mensaje', [MensajeController::class, 'guardar']);

Route::get('/registros', [MensajeController::class, 'registros']);
