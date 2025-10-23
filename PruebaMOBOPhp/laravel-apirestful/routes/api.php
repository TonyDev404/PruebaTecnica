<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EntidadController;

//La ultima parte de la linea es el metodo o funcion que queremos llamar, mientras que la primera parte es el endpoin que queremos declarar para acceder a este
Route::get('/entidades', [EntidadController::class, "index"]);

// Ponemos {id} para darle una entidad en especifico y no afectar a las demas entidades
Route::get('/buscar-entidad/{id}', [EntidadController::class, "show"]);

Route::post('/crear-entidad', [EntidadController::class, "store"]);

Route::delete('/eliminar-entidad/{id}',[EntidadController::class, "destroy"]);

Route::put('/actualizar-entidad/{id}', [EntidadController::class, "update"]);


