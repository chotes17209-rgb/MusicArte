@extends('layouts.app')
@section('titulo', 'Horarios')

@section('contenido')
@include('horarios._tabs')

<x-page-head titulo="Lista de horarios" subtitulo="Aquí se crean y editan los horarios fijos de cada alumno por periodo. Luego «Generar clases» los pasa al calendario.">
    <form method="GET" data-autofiltro>
        <select name="periodo_id" class="form-select" aria-label="Periodo">
            @foreach($periodos as $p)
                <option value="{{ $p->id }}" @selected($periodoId == $p->id)>{{ $p->nombre }}</option>
            @endforeach
        </select>
    </form>
    <button class="btn btn-light solo-editor" data-bs-toggle="modal" data-bs-target="#modalGenerar"><i class="bi bi-calendar-plus me-1"></i> Generar clases</button>
    <button class="btn btn-morado" data-bs-toggle="modal" data-bs-target="#modalHorario" onclick="nuevoHorario()"><i class="bi bi-plus-lg me-1"></i> Nuevo horario</button>
</x-page-head>
<p class="small text-muted mb-2">{{ $horarios->count() }} horarios en este periodo.</p>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Alumno</th><th>Día</th><th>Hora</th><th>Maestro</th><th>Especialidad</th><th>Salón</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            @forelse($horarios as $h)
                <tr>
                    <td class="fw-semibold">{{ $h->alumno->nombre ?? '—' }}</td>
                    <td>{{ $h->diaLabel() }}</td>
                    <td>{{ \Carbon\Carbon::parse($h->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($h->hora_fin)->format('H:i') }}</td>
                    <td>{{ $h->maestro->nombre ?? '—' }}</td>
                    <td>{{ $h->especialidad->nombre ?? '—' }}</td>
                    <td>{{ $h->salon ?? '—' }}</td>
                    <td>@if($h->activo)<span class="badge bg-success">Activo</span>@else<span class="badge bg-secondary">Inactivo</span>@endif</td>
                    <td class="text-end">
                        <a href="{{ route('horarios.show', $h) }}" class="btn btn-sm btn-light btn-icon" title="Ver"><i class="bi bi-eye"></i></a>
                        <button class="btn btn-sm btn-light btn-icon" onclick="editarHorario({{ $h->id }})" title="Editar"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-light btn-icon text-danger" onclick="eliminarHorario({{ $h->id }}, '{{ $h->alumno->nombre ?? '' }}')" title="Eliminar"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No hay horarios registrados para este periodo.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL HORARIO -->
<div class="modal fade" id="modalHorario" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="formHorario">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModalHorario">Nuevo Horario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="horario_id">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alumno</label>
                    <select class="form-select" id="horario_alumno_id" required>
                        <option value="">-- Selecciona --</option>
                        @foreach($alumnos as $a)
                            <option value="{{ $a->id }}">{{ $a->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Maestro</label>
                        <select class="form-select" id="horario_maestro_id">
                            <option value="">-- Selecciona --</option>
                            @foreach($maestros as $m)
                                <option value="{{ $m->id }}">{{ $m->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Especialidad / Taller</label>
                        <select class="form-select" id="horario_especialidad_id">
                            <option value="">-- Selecciona --</option>
                            @foreach($especialidades as $esp)
                                <option value="{{ $esp->id }}">{{ $esp->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Periodo</label>
                    <select class="form-select" id="horario_periodo_id" required>
                        @foreach($periodos as $p)
                            <option value="{{ $p->id }}" @selected($periodoId == $p->id)>{{ $p->nombre }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Cada mes es un periodo distinto: así se conserva el historial de con que maestro estuvo cada alumno.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Día de la semana</label>
                    <select class="form-select" id="horario_dia_semana" required>
                        <option value="1">Lunes</option><option value="2">Martes</option><option value="3">Miércoles</option>
                        <option value="4">Jueves</option><option value="5">Viernes</option><option value="6">Sábado</option><option value="7">Domingo</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-semibold">Hora inicio</label>
                        <input type="time" class="form-control" id="horario_hora_inicio" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-semibold">Hora fin</label>
                        <input type="time" class="form-control" id="horario_hora_fin" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Salón / Ambiente</label>
                    <input type="text" class="form-control" id="horario_salon">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="horario_activo" checked>
                    <label class="form-check-label small">Horario activo</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-morado">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL GENERAR CLASES -->
<div class="modal fade" id="modalGenerar" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="formGenerar">
            <div class="modal-header">
                <h5 class="modal-title">Generar clases en el calendario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">Crea las clases que falten en el rango de fechas indicado. Cada alumno recibe clases solo según el horario del periodo (mes) de cada fecha.</p>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-semibold">Desde</label>
                        <input type="date" class="form-control" id="generar_desde" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label small fw-semibold">Hasta</label>
                        <input type="date" class="form-control" id="generar_hasta" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-morado">Generar</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modalHorario = new bootstrap.Modal('#modalHorario');
    const modalGenerar = new bootstrap.Modal('#modalGenerar');

    function nuevoHorario() {
        document.getElementById('formHorario').reset();
        document.getElementById('horario_id').value = '';
        document.getElementById('horario_periodo_id').value = '{{ $periodoId }}';
        document.getElementById('tituloModalHorario').innerText = 'Nuevo Horario';
    }

    async function editarHorario(id) {
        const res = await maFetch(`/horarios/${id}/edit`);
        if (!res) return;
        const d = res.data;
        document.getElementById('horario_id').value = d.id;
        document.getElementById('horario_alumno_id').value = d.alumno_id;
        document.getElementById('horario_maestro_id').value = d.maestro_id ?? '';
        document.getElementById('horario_especialidad_id').value = d.especialidad_id ?? '';
        document.getElementById('horario_periodo_id').value = d.periodo_id ?? '{{ $periodoId }}';
        document.getElementById('horario_dia_semana').value = d.dia_semana;
        document.getElementById('horario_hora_inicio').value = d.hora_inicio;
        document.getElementById('horario_hora_fin').value = d.hora_fin;
        document.getElementById('horario_salon').value = d.salon ?? '';
        document.getElementById('horario_activo').checked = !!d.activo;
        document.getElementById('tituloModalHorario').innerText = 'Editar Horario';
        modalHorario.show();
    }

    document.getElementById('formHorario').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('horario_id').value;
        const payload = {
            alumno_id: document.getElementById('horario_alumno_id').value,
            maestro_id: document.getElementById('horario_maestro_id').value || null,
            especialidad_id: document.getElementById('horario_especialidad_id').value || null,
            periodo_id: document.getElementById('horario_periodo_id').value,
            dia_semana: document.getElementById('horario_dia_semana').value,
            hora_inicio: document.getElementById('horario_hora_inicio').value,
            hora_fin: document.getElementById('horario_hora_fin').value,
            salon: document.getElementById('horario_salon').value,
            activo: document.getElementById('horario_activo').checked ? 1 : 0,
        };
        const url = id ? `/horarios/${id}` : '/horarios';
        const res = await maFetch(url, {
            method: id ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        if (res && res.ok) {
            maToast('success', res.message);
            modalHorario.hide();
            setTimeout(() => location.reload(), 700);
        }
    });

    async function eliminarHorario(id, nombre) {
        if (!(await maConfirmarEliminar(`el horario de ${nombre}`))) return;
        const res = await maFetch(`/horarios/${id}`, { method: 'DELETE' });
        if (res && res.ok) {
            maToast('success', res.message);
            setTimeout(() => location.reload(), 700);
        }
    }

    document.getElementById('formGenerar').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            desde: document.getElementById('generar_desde').value,
            hasta: document.getElementById('generar_hasta').value,
        };
        const res = await maFetch('/horarios-generar-clases', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        if (res && res.ok) {
            maToast('success', res.message);
            modalGenerar.hide();
        }
    });
</script>
@endpush
