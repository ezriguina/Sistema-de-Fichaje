<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * DATOS DE EJEMPLO SOLO PARA PREVISUALIZAR LAS VISTAS.
 *
 * Cuando tengas modelos y base de datos, sustituye cada llamada
 * DemoData::xxx() de los controladores por tu consulta Eloquent
 * (p. ej. Trabajador::paginate(10)) y borra esta clase.
 *
 * Las vistas usan sintaxis de objeto ($trabajador->nombre), asi que
 * funcionaran igual con modelos Eloquent siempre que los campos
 * tengan estos nombres (o ajustes la vista).
 */
class DemoData
{
    private static function toObjects(array $rows): Collection
    {
        return collect($rows)->map(fn (array $row) => (object) $row);
    }

    public static function empresas(): Collection
    {
        return self::toObjects([
            ['id' => 1, 'nombre' => 'Tecnosur S.L.', 'cif' => 'B12345678', 'email' => 'info@tecnosur.es', 'telefono' => '955 123 456', 'direccion' => 'Av. de la Innovación 12, Sevilla', 'sector' => 'Tecnología', 'trabajadores' => 24, 'estado' => 'Activa'],
            ['id' => 2, 'nombre' => 'Logística Norte', 'cif' => 'B87654321', 'email' => 'contacto@logisticanorte.es', 'telefono' => '944 987 654', 'direccion' => 'Pol. Ind. Zorrotza 4, Bilbao', 'sector' => 'Logística', 'trabajadores' => 58, 'estado' => 'Activa'],
            ['id' => 3, 'nombre' => 'Clínica Dental Sonrisa', 'cif' => 'B11223344', 'email' => 'hola@clinicasonrisa.es', 'telefono' => '911 223 344', 'direccion' => 'C/ Alcalá 150, Madrid', 'sector' => 'Salud', 'trabajadores' => 9, 'estado' => 'Activa'],
            ['id' => 4, 'nombre' => 'Construcciones Levante', 'cif' => 'B55667788', 'email' => 'admin@conslevante.es', 'telefono' => '963 556 677', 'direccion' => 'C/ Colón 33, Valencia', 'sector' => 'Construcción', 'trabajadores' => 31, 'estado' => 'Inactiva'],
        ]);
    }

    public static function usuarios(): Collection
    {
        return self::toObjects([
            ['id' => 1, 'name' => 'Laura Gómez', 'email' => 'laura@tecnosur.es', 'rol' => 'Administrador', 'empresa' => 'Tecnosur S.L.', 'estado' => 'Activo', 'ultimo_acceso' => '01/12/2026 08:42'],
            ['id' => 2, 'name' => 'Carlos Ruiz', 'email' => 'carlos@logisticanorte.es', 'rol' => 'Administrador', 'empresa' => 'Logística Norte', 'estado' => 'Activo', 'ultimo_acceso' => '30/11/2026 17:15'],
            ['id' => 3, 'name' => 'Marta Soler', 'email' => 'marta@tecnosur.es', 'rol' => 'Trabajador', 'empresa' => 'Tecnosur S.L.', 'estado' => 'Activo', 'ultimo_acceso' => '01/12/2026 09:01'],
            ['id' => 4, 'name' => 'Javier Pérez', 'email' => 'javier@conslevante.es', 'rol' => 'Trabajador', 'empresa' => 'Construcciones Levante', 'estado' => 'Inactivo', 'ultimo_acceso' => '12/10/2026 14:30'],
            ['id' => 5, 'name' => 'Ana Torres', 'email' => 'ana@clinicasonrisa.es', 'rol' => 'Trabajador', 'empresa' => 'Clínica Dental Sonrisa', 'estado' => 'Activo', 'ultimo_acceso' => '01/12/2026 08:05'],
        ]);
    }

    public static function trabajadores(): Collection
    {
        return self::toObjects([
            ['id' => 1, 'nombre' => 'Marta Soler', 'email' => 'marta@tecnosur.es', 'dni' => '12345678A', 'telefono' => '600 111 222', 'cargo' => 'Desarrolladora', 'empresa' => 'Tecnosur S.L.', 'horario' => 'Jornada completa', 'estado' => 'Activo', 'fecha_alta' => '15/01/2025'],
            ['id' => 2, 'nombre' => 'Pablo Navarro', 'email' => 'pablo@tecnosur.es', 'dni' => '23456789B', 'telefono' => '600 333 444', 'cargo' => 'Diseñador UX', 'empresa' => 'Tecnosur S.L.', 'horario' => 'Jornada completa', 'estado' => 'Activo', 'fecha_alta' => '03/03/2025'],
            ['id' => 3, 'nombre' => 'Ana Torres', 'email' => 'ana@clinicasonrisa.es', 'dni' => '34567890C', 'telefono' => '600 555 666', 'cargo' => 'Higienista', 'empresa' => 'Clínica Dental Sonrisa', 'horario' => 'Turno de tarde', 'estado' => 'Activo', 'fecha_alta' => '21/06/2025'],
            ['id' => 4, 'nombre' => 'Javier Pérez', 'email' => 'javier@conslevante.es', 'dni' => '45678901D', 'telefono' => '600 777 888', 'cargo' => 'Encargado de obra', 'empresa' => 'Construcciones Levante', 'horario' => 'Jornada partida', 'estado' => 'Inactivo', 'fecha_alta' => '10/09/2024'],
            ['id' => 5, 'nombre' => 'Lucía Fernández', 'email' => 'lucia@logisticanorte.es', 'dni' => '56789012E', 'telefono' => '600 999 000', 'cargo' => 'Operaria de almacén', 'empresa' => 'Logística Norte', 'horario' => 'Turno de mañana', 'estado' => 'Activo', 'fecha_alta' => '02/02/2026'],
        ]);
    }

    public static function horarios(): Collection
    {
        return self::toObjects([
            ['id' => 1, 'nombre' => 'Jornada completa', 'hora_entrada' => '09:00', 'hora_salida' => '17:30', 'descanso' => 30, 'dias' => 'Lun - Vie', 'horas_semana' => 40, 'trabajadores' => 18],
            ['id' => 2, 'nombre' => 'Turno de mañana', 'hora_entrada' => '06:00', 'hora_salida' => '14:00', 'descanso' => 20, 'dias' => 'Lun - Sáb', 'horas_semana' => 40, 'trabajadores' => 22],
            ['id' => 3, 'nombre' => 'Turno de tarde', 'hora_entrada' => '14:00', 'hora_salida' => '22:00', 'descanso' => 20, 'dias' => 'Lun - Vie', 'horas_semana' => 40, 'trabajadores' => 12],
            ['id' => 4, 'nombre' => 'Jornada partida', 'hora_entrada' => '08:00', 'hora_salida' => '18:00', 'descanso' => 120, 'dias' => 'Lun - Vie', 'horas_semana' => 40, 'trabajadores' => 9],
        ]);
    }

    public static function fichajes(): Collection
    {
        return self::toObjects([
            ['id' => 1, 'trabajador' => 'Marta Soler', 'empresa' => 'Tecnosur S.L.', 'fecha' => '01/12/2026', 'entrada' => '08:58', 'salida' => '—', 'pausa' => '00:00', 'total' => '—', 'estado' => 'En curso'],
            ['id' => 2, 'trabajador' => 'Pablo Navarro', 'empresa' => 'Tecnosur S.L.', 'fecha' => '01/12/2026', 'entrada' => '09:04', 'salida' => '—', 'pausa' => '00:15', 'total' => '—', 'estado' => 'En curso'],
            ['id' => 3, 'trabajador' => 'Lucía Fernández', 'empresa' => 'Logística Norte', 'fecha' => '30/11/2026', 'entrada' => '06:01', 'salida' => '14:05', 'pausa' => '00:20', 'total' => '07:44', 'estado' => 'Completo'],
            ['id' => 4, 'trabajador' => 'Ana Torres', 'empresa' => 'Clínica Dental Sonrisa', 'fecha' => '30/11/2026', 'entrada' => '14:00', 'salida' => '—', 'pausa' => '00:00', 'total' => '—', 'estado' => 'Incidencia'],
            ['id' => 5, 'trabajador' => 'Marta Soler', 'empresa' => 'Tecnosur S.L.', 'fecha' => '30/11/2026', 'entrada' => '09:00', 'salida' => '17:35', 'pausa' => '00:30', 'total' => '08:05', 'estado' => 'Completo'],
        ]);
    }

    /** Eventos (entrada, pausa, salida...) de un fichaje concreto. */
    public static function eventosFichaje(): Collection
    {
        return self::toObjects([
            ['tipo' => 'in', 'hora' => '09:00', 'texto' => 'Entrada registrada'],
            ['tipo' => 'pause', 'hora' => '11:30', 'texto' => 'Inicio de pausa'],
            ['tipo' => 'in', 'hora' => '11:45', 'texto' => 'Fin de pausa'],
            ['tipo' => 'out', 'hora' => '17:35', 'texto' => 'Salida registrada'],
        ]);
    }

    /** Resumen mensual por trabajador (listado de informes). */
    public static function informes(): Collection
    {
        return self::toObjects([
            ['id' => 1, 'trabajador' => 'Marta Soler', 'periodo' => 'Noviembre 2026', 'dias' => 21, 'horas' => 168.5, 'esperadas' => 168, 'incidencias' => 0],
            ['id' => 2, 'trabajador' => 'Pablo Navarro', 'periodo' => 'Noviembre 2026', 'dias' => 20, 'horas' => 158.0, 'esperadas' => 168, 'incidencias' => 1],
            ['id' => 3, 'trabajador' => 'Lucía Fernández', 'periodo' => 'Noviembre 2026', 'dias' => 22, 'horas' => 171.2, 'esperadas' => 168, 'incidencias' => 0],
            ['id' => 4, 'trabajador' => 'Ana Torres', 'periodo' => 'Noviembre 2026', 'dias' => 19, 'horas' => 151.3, 'esperadas' => 160, 'incidencias' => 2],
        ]);
    }

    /** Fichajes del trabajador conectado (historial y panel). */
    public static function misFichajes(): Collection
    {
        return self::toObjects([
            ['id' => 1, 'fecha' => '30/11/2026', 'dia' => 'Lunes', 'entrada' => '09:00', 'salida' => '17:35', 'pausa' => '00:30', 'total' => '08:05', 'estado' => 'Completo'],
            ['id' => 2, 'fecha' => '27/11/2026', 'dia' => 'Viernes', 'entrada' => '08:55', 'salida' => '17:00', 'pausa' => '00:30', 'total' => '07:35', 'estado' => 'Completo'],
            ['id' => 3, 'fecha' => '26/11/2026', 'dia' => 'Jueves', 'entrada' => '09:10', 'salida' => '17:40', 'pausa' => '00:30', 'total' => '08:00', 'estado' => 'Completo'],
            ['id' => 4, 'fecha' => '25/11/2026', 'dia' => 'Miércoles', 'entrada' => '09:02', 'salida' => '—', 'pausa' => '00:00', 'total' => '—', 'estado' => 'Incidencia'],
            ['id' => 5, 'fecha' => '24/11/2026', 'dia' => 'Martes', 'entrada' => '09:00', 'salida' => '17:30', 'pausa' => '00:30', 'total' => '08:00', 'estado' => 'Completo'],
        ]);
    }

    public static function incidencias(): Collection
    {
        return self::toObjects([
            ['id' => 1, 'tipo' => 'Olvido de salida', 'fecha' => '25/11/2026', 'descripcion' => 'Olvidé fichar la salida. Salí a las 17:30.', 'estado' => 'Pendiente'],
            ['id' => 2, 'tipo' => 'Error de fichaje', 'fecha' => '12/11/2026', 'descripcion' => 'Fiché la entrada dos veces por error.', 'estado' => 'Aprobada'],
            ['id' => 3, 'tipo' => 'Cambio de horario', 'fecha' => '03/11/2026', 'descripcion' => 'Visita médica por la mañana.', 'estado' => 'Rechazada'],
        ]);
    }

    /** Perfil del trabajador conectado. */
    public static function perfil(): object
    {
        return (object) [
            'nombre' => 'Marta Soler',
            'email' => 'marta@tecnosur.es',
            'dni' => '12345678A',
            'telefono' => '600 111 222',
            'cargo' => 'Desarrolladora',
            'empresa' => 'Tecnosur S.L.',
            'horario' => 'Jornada completa (09:00 - 17:30)',
            'fecha_alta' => '15/01/2025',
        ];
    }
}
