<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\Request;

class IncidenciaController extends Controller
{
    public function index()
    {
        // TODO (backend): incidencias del trabajador autenticado.
        return view('trabajadores.incidencias.index', ['incidencias' => DemoData::incidencias()]);
    }

    public function create()
    {
        return view('trabajadores.incidencias.create');
    }

    public function store(Request $request)
    {
        // TODO (backend): validar (tipo, fecha, descripcion) y guardar.
        return redirect()->route('trabajador.incidencias.index')->with('success', 'Incidencia enviada (demo: falta implementar el guardado).');
    }
}
