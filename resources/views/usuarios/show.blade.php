@extends('layouts.app')
@section('titulo', 'Usuario')

@section('contenido')
<x-page-head :titulo="$usuario->name" :subtitulo="$usuario->email" :volver="route('usuarios.index')" volver-texto="Usuarios" />

<div class="card p-3">
    <dl class="ficha mb-0">
        <dt>Rol</dt><dd>{{ $usuario->rolLabel() }}</dd>
        <dt>Estado</dt><dd>@if($usuario->activo)<span class="badge bg-success">Puede iniciar sesión</span>@else<span class="badge bg-secondary">Sin acceso</span>@endif</dd>
        <dt>Permisos</dt>
        <dd>{{ match ($usuario->role) {
            'admin' => 'Todo el sistema: precios, pagos, planilla, usuarios.',
            'asistente' => 'Marca la asistencia y consulta alumnos, horarios y lo que debe cada alumno. No registra pagos ni cambia alumnos, talleres ni maestros.',
            default => 'Operación diaria: alumnos, horarios, asistencia, calendario. No cambia precios ni pagos.',
        } }}</dd>
        <dt>Creado</dt><dd>{{ optional($usuario->created_at)->format('d/m/Y H:i') ?? '—' }}</dd>
        <dt>Última actualización</dt><dd>{{ optional($usuario->updated_at)->format('d/m/Y H:i') ?? '—' }}</dd>
    </dl>
</div>
@endsection
