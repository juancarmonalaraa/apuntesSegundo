<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegaloController;

Route::get('/regalos', [RegaloController::class, 'index'])->name('regalos.index');
Route::get('/regalos/{id}', [RegaloController::class, 'detalle'])->whereNumber('id')->name('regalos.detalle');
Route::get('/regalos/{id}/solicitar', [RegaloController::class, 'formulario'])->whereNumber('id')->name('regalos.formulario');
Route::post('/regalos/{id}/solicitar', [RegaloController::class, 'guardar'])->whereNumber('id')->name('regalos.guardar');
Route::get('/prueba', function () {
    return 'Laravel funciona correctamente';
});