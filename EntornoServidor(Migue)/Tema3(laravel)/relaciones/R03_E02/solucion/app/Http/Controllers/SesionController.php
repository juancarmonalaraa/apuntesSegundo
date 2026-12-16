<?php
namespace App\Http\Controllers;

use App\Datos\Catalogo;
use Illuminate\Http\Request;

class SesionController extends Controller
{
    public function index()
    {
        return view('sesiones.index', ['sesiones' => Catalogo::todos()]);
    }

    public function detalle(int $id)
    {
        $sesion = Catalogo::buscar($id);
        if ($sesion === null) {
            abort(404);
        }
        return view('sesiones.detalle', ['sesion' => $sesion]);
    }

    public function formulario(int $id)
    {
        $sesion = Catalogo::buscar($id);
        if ($sesion === null) {
            abort(404);
        }
        return view('sesiones.formulario', ['sesion' => $sesion]);
    }

    public function guardar(Request $request, int $id)
    {
        $sesion = Catalogo::buscar($id);
        if ($sesion === null) {
            abort(404);
        }

        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:40',
            'cantidad' => 'required|integer|min:1|max:5',
            'tipo' => 'required|in:general,reducida',
        ]);

        $cantidad = (int) $datos['cantidad'];
        $precio = $datos['tipo'] === 'general' ? $sesion['general'] : $sesion['reducida'];
        $total = $precio * $cantidad;

        return view('sesiones.confirmacion', [
            'sesion' => $sesion,
            'nombre' => $datos['nombre'],
            'cantidad' => $cantidad,
            'tipo' => $datos['tipo'],
            'precio' => $precio,
            'total' => $total,
        ]);
    }
}
