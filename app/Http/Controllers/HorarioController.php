<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function index()
    {
        // TODO (backend): Horario::all()
        return view('admin.horarios.index', ['horarios' => DemoData::horarios()]);
    }

    public function create()
    {
        return view('admin.horarios.create');
    }

    public function store(Request $request)
    {
        // TODO (backend): validar y guardar.
        return redirect()->route('admin.horarios.index')->with('success', 'Horario creado (demo: falta implementar el guardado).');
    }

    public function edit(string $id)
    {
        $horario = DemoData::horarios()->firstWhere('id', (int) $id) ?? abort(404);

        return view('admin.horarios.edit', ['horario' => $horario]);
    }

    public function update(Request $request, string $id)
    {
        // TODO (backend): validar y actualizar.
        return redirect()->route('admin.horarios.index')->with('success', 'Horario actualizado (demo).');
    }

    public function destroy(string $id)
    {
        // TODO (backend): eliminar.
        return redirect()->route('admin.horarios.index')->with('success', 'Horario eliminado (demo).');
    }
}
