<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SesionController;

Route::get('/sesiones', [SesionController::class, 'index'])->name('sesiones.index');
Route::get('/sesiones/{id}', [SesionController::class, 'detalle'])->whereNumber('id')->name('sesiones.detalle');
Route::get('/sesiones/{id}/entradas', [SesionController::class, 'formulario'])->whereNumber('id')->name('sesiones.formulario');
Route::post('/sesiones/{id}/entradas', [SesionController::class, 'guardar'])->whereNumber('id')->name('sesiones.guardar');
