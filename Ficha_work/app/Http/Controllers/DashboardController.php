<?php

namespace App\Http\Controllers;

use App\Support\DemoData;

class DashboardController extends Controller
{
    /** Panel del administrador. */
    public function admin()
    {
        // TODO (backend): sustituir por consultas reales (conteos, últimos fichajes...).
        return view('admin.dashboard', [
            'stats' => [
                'trabajadores' => 142,
                'fichando_ahora' => 87,
                'incidencias' => 6,
                'empresas' => 4,
            ],
            'ultimosFichajes' => DemoData::fichajes(),
        ]);
    }

    /** Panel del trabajador. */
    public function trabajador()
    {
        // TODO (backend): datos del trabajador autenticado.
        return view('trabajadores.dashboard', [
            'perfil' => DemoData::perfil(),
            'resumen' => [
                'horas_hoy' => '04:12',
                'horas_semana' => '31:40',
                'horas_mes' => '128:05',
                'incidencias_pendientes' => 1,
            ],
            'ultimosFichajes' => DemoData::misFichajes()->take(4),
        ]);
    }
}
