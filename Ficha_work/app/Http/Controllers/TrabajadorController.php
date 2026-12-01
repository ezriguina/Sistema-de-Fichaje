<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\Request;

class TrabajadorController extends Controller
{
    public function index()
    {
        // TODO (backend): Trabajador::paginate(10)
        return view('admin.trabajadores.index', ['trabajadores' => DemoData::trabajadores()]);
    }

    public function create()
    {
        return view('admin.trabajadores.create', [
            'empresas' => DemoData::empresas(),
            'horarios' => DemoData::horarios(),
        ]);
    }

    public function store(Request $request)
    {
        // TODO (backend): validar y guardar.
        return redirect()->route('admin.trabajadores.index')->with('success', 'Trabajador creado (demo: falta implementar el guardado).');
    }

    public function show(string $id)
    {
        $trabajador = DemoData::trabajadores()->firstWhere('id', (int) $id) ?? abort(404);

        return view('admin.trabajadores.show', [
            'trabajador' => $trabajador,
            'fichajes' => DemoData::misFichajes()->take(4),
        ]);
    }

    public function edit(string $id)
    {
        $trabajador = DemoData::trabajadores()->firstWhere('id', (int) $id) ?? abort(404);

        return view('admin.trabajadores.edit', [
            'trabajador' => $trabajador,
            'empresas' => DemoData::empresas(),
            'horarios' => DemoData::horarios(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        // TODO (backend): validar y actualizar.
        return redirect()->route('admin.trabajadores.show', $id)->with('success', 'Trabajador actualizado (demo).');
    }

    public function destroy(string $id)
    {
        // TODO (backend): eliminar.
        return redirect()->route('admin.trabajadores.index')->with('success', 'Trabajador eliminado (demo).');
    }
}
