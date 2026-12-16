<?php

namespace App\Http\Controllers;

use App\Datos\Catalogo;
use Illuminate\Http\Request;

class SesionController extends Controller
{
    public function index()
    {
        return view('sesiones.index', [
            'sesiones' => Catalogo::todos()
        ]);
    }
    public function detalle(int $id)
    {
        $sesion = Catalogo::buscar($id);
        if ($sesion === null) {
            abort(404);
        }
        return view('sesiones.detalle', [
            'sesion' => $sesion
        ]);
    }
    public function formulario(int $id)
    {
        $sesion = Catalogo::buscar($id);
        if ($sesion === null) {
            abort(404);
        }
        return view('sesiones.formulario', [
            'sesion' => $sesion
        ]);
    }
    public function guardar(Request $request, int $id)
    {
        $sesion = Catalogo::buscar($id);
        if ($sesion === null) {
            abort(404);
        }
        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:40',
            'tipo' => 'required|in:general,reducida',
            'cantidad' => 'required|integer|min:1|max:5',

        ]);
        if ($datos['tipo'] == 'general') {
            $precio = $sesion['general'];
        } else {
            $precio = $sesion['reducida'];
        }
        $total = $precio * $datos['cantidad'];

        return view('sesiones.confirmacion', [
            'sesion' => $sesion,
            'nombre' => $datos['nombre'],
            'tipo' => $datos['tipo'],
            'cantidad' => $datos['cantidad'],
            'precio' => $precio,
            'total' => $total
        ]);
    }
}
