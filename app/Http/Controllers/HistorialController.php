<?php

namespace App\Http\Controllers;

use App\Support\DemoData;

class HistorialController extends Controller
{
    public function index()
    {
        // TODO (backend): fichajes del trabajador autenticado, con filtro por mes y paginación.
        return view('trabajadores.historial', ['fichajes' => DemoData::misFichajes()]);
    }
}
