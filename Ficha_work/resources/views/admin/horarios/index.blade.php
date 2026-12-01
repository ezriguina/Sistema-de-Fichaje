@extends('layouts.admin')

@section('title', 'Horarios')

@section('content')

    <div class="page-header">
        <div>
            <h1>Horarios</h1>
            <p>Define las jornadas que se asignan a los trabajadores.</p>
        </div>
        <a href="{{ route('admin.horarios.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo horario
        </a>
    </div>

    <div class="row g-3">
        @forelse ($horarios as $horario)
            <div class="col-md-6 col-xl-4">
                <div class="wt-card h-100">
                    <div class="wt-card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon purple" style="width:46px;height:46px;font-size:1.3rem;"><i class="bi bi-calendar-week"></i></div>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.horarios.edit', $horario->id) }}" class="btn btn-light btn-icon border" title="Editar"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.horarios.destroy', $horario->id) }}"
                                    onsubmit="return confirm('¿Eliminar este horario? Esta acción no se puede deshacer.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-icon border text-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>

                        <h2 class="h5 fw-bold">{{ $horario->nombre }}</h2>
                        <p class="display-6 fw-bold mb-1" style="font-size:1.6rem;">
                            {{ $horario->hora_entrada }} <span class="text-muted">–</span> {{ $horario->hora_salida }}
                        </p>
                        <p class="text-muted small mb-3">{{ $horario->dias }} · Descanso {{ $horario->descanso }} min</p>

                        <div class="d-flex justify-content-between small text-muted pt-3 border-top">
                            <span><i class="bi bi-clock"></i> {{ $horario->horas_semana }} h/semana</span>
                            <span><i class="bi bi-people"></i> {{ $horario->trabajadores }} trabajadores</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="wt-card"><div class="empty-state"><i class="bi bi-calendar-week"></i><p class="mb-0 mt-2">Todavía no hay horarios.</p></div></div>
            </div>
        @endforelse
    </div>

@endsection
