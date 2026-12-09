<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TallerController extends Controller
{
    public function index()
    {
        $talleres = [
            ['id' => 1, 'nombre' => 'Fotografía', 'plazas' => 12],
            ['id' => 2, 'nombre' => 'Robótica', 'plazas' => 8],
            ['id' => 3, 'nombre' => 'Dibujo', 'plazas' => 15],
        ];
        return view('talleres.index', ['talleres' => $talleres]);
    }
    public function obtenerTalleres(){+
        foreach ($talleres as $taller) {
            # code...
        }
    }
}
