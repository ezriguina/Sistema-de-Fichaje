<?php

namespace App\Http\Controllers;

use App\Support\DemoData;

class InformeController extends Controller
{
    public function index()
    {
        // TODO (backend): resumen mensual por trabajador, con filtros (mes, empresa).
        return view('admin.informes.index', ['informes' => DemoData::informes()]);
    }

    public function show(string $id)
    {
        $informe = DemoData::informes()->firstWhere('id', (int) $id) ?? abort(404);

        return view('admin.informes.show', [
            'informe' => $informe,
            'fichajes' => DemoData::misFichajes(),
        ]);
    }
}
