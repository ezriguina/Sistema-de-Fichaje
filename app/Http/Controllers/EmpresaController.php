<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index()
    {
        // TODO (backend): Empresa::paginate(10)
        return view('admin.empresas.index', ['empresas' => DemoData::empresas()]);
    }

    public function create()
    {
        return view('admin.empresas.create');
    }

    public function store(Request $request)
    {
        // TODO (backend): validar y guardar.
        return redirect()->route('admin.empresas.index')->with('success', 'Empresa creada (demo: falta implementar el guardado).');
    }

    public function show(string $id)
    {
        // TODO (backend): Empresa::findOrFail($id)
        $empresa = DemoData::empresas()->firstWhere('id', (int) $id) ?? abort(404);

        return view('admin.empresas.show', ['empresa' => $empresa, 'trabajadores' => DemoData::trabajadores()->take(3)]);
    }

    public function edit(string $id)
    {
        $empresa = DemoData::empresas()->firstWhere('id', (int) $id) ?? abort(404);

        return view('admin.empresas.edit', ['empresa' => $empresa]);
    }

    public function update(Request $request, string $id)
    {
        // TODO (backend): validar y actualizar.
        return redirect()->route('admin.empresas.show', $id)->with('success', 'Empresa actualizada (demo).');
    }

    public function destroy(string $id)
    {
        // TODO (backend): eliminar.
        return redirect()->route('admin.empresas.index')->with('success', 'Empresa eliminada (demo).');
    }
}
