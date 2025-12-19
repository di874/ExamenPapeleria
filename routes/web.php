<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PedidoController;

Route::get('/', function () {
    return view('welcome');
});

// CRUD completo para pedidos especiales
Route::resource('pedidos', PedidoController::class);
