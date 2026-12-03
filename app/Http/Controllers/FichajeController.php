<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use Illuminate\Http\Request;

class FichajeController extends Controller
{
    /* ---------- Administrador ---------- */

    public function index()
    {
        // TODO (backend): Fichaje::with('trabajador')->latest()->paginate(15)
        return view('admin.fichajes.index', ['fichajes' => DemoData::fichajes()]);
    }

    public function show(string $id)
    {
        $fichaje = DemoData::fichajes()->firstWhere('id', (int) $id) ?? abort(404);

        return view('admin.fichajes.show', [
            'fichaje' => $fichaje,
            'eventos' => DemoData::eventosFichaje(),
        ]);
    }

    /* ---------- Trabajador ---------- */

    public function trabajador()
    {
        // TODO (backend): estado real de la jornada (sin iniciar / activa / en pausa).
        return view('trabajadores.fichaje', [
            'estado' => 'sin_iniciar', // sin_iniciar | activa | pausa
            'eventosHoy' => collect(),
            'perfil' => DemoData::perfil(),
        ]);
    }

    public function entrada(Request $request)
    {
        // TODO (backend): crear fichaje de entrada.
        return back()->with('success', 'Entrada registrada (demo).');
    }

    public function pausa(Request $request)
    {
        // TODO (backend): iniciar / terminar pausa.
        return back()->with('info', 'Pausa registrada (demo).');
    }

    public function salida(Request $request)
    {
        // TODO (backend): cerrar el fichaje y calcular horas.
        return back()->with('success', 'Salida registrada (demo).');
    }
}
