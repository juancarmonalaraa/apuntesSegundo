<?php
namespace App\Http\Controllers;

use App\Datos\Catalogo;
use Illuminate\Http\Request;

class RegaloController extends Controller
{
    public function index()
    {
        return view('regalos.index', ['regalos' => Catalogo::todos()]);
    }

    public function detalle(int $id)
    {
        $regalo = Catalogo::buscar($id);
        if ($regalo === null) {
            abort(404);
        }
        return view('regalos.detalle', ['regalo' => $regalo]);
    }

    public function formulario(int $id)
    {
        $regalo = Catalogo::buscar($id);
        if ($regalo === null) {
            abort(404);
        }
        return view('regalos.formulario', ['regalo' => $regalo]);
    }

    public function guardar(Request $request, int $id)
    {
        $regalo = Catalogo::buscar($id);
        if ($regalo === null) {
            abort(404);
        }

        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:40',
            'cantidad' => 'required|integer|min:1|max:4',
            'envoltorio' => 'required|in:clasico,navideno',
        ]);

        $cantidad = (int) $datos['cantidad'];
        $precio = $regalo['precio'];
        $total = $precio * $cantidad;

        return view('regalos.confirmacion', [
            'regalo' => $regalo,
            'nombre' => $datos['nombre'],
            'cantidad' => $cantidad,
            'envoltorio' => $datos['envoltorio'],
            'precio' => $precio,
            'total' => $total,
        ]);
    }
}
