<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        // TODO (backend): User::paginate(10)
        return view('admin.usuarios.index', ['usuarios' => DemoData::usuarios()]);
    }

    public function create()
    {
        return view('admin.usuarios.create', ['empresas' => DemoData::empresas()]);
    }

    public function store(Request $request)
    {
        // TODO (backend): validar y guardar.
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado (demo: falta implementar el guardado).');
    }

    public function show(string $id)
    {
        $usuario = DemoData::usuarios()->firstWhere('id', (int) $id) ?? abort(404);

        return view('admin.usuarios.show', ['usuario' => $usuario]);
    }

    public function edit(string $id)
    {
        $usuario = DemoData::usuarios()->firstWhere('id', (int) $id) ?? abort(404);

        return view('admin.usuarios.edit', ['usuario' => $usuario, 'empresas' => DemoData::empresas()]);
    }

    public function update(Request $request, string $id)
    {
        // TODO (backend): validar y actualizar.
        return redirect()->route('admin.usuarios.show', $id)->with('success', 'Usuario actualizado (demo).');
    }

    public function destroy(string $id)
    {
        // TODO (backend): eliminar.
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado (demo).');
    }
}
