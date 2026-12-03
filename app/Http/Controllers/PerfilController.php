<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function show()
    {
        // TODO (backend): datos del usuario autenticado.
        return view('trabajadores.perfil', ['perfil' => DemoData::perfil()]);
    }

    public function update(Request $request)
    {
        // TODO (backend): validar y actualizar datos de contacto.
        return back()->with('success', 'Perfil actualizado (demo).');
    }

    public function password(Request $request)
    {
        // TODO (backend): validar contraseña actual y guardar la nueva.
        return back()->with('success', 'Contraseña actualizada (demo).');
    }
}
