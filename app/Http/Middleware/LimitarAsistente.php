<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Usuario "Asistente": lleva la asistencia y puede consultar (alumnos,
 * horarios, cuanto debe cada alumno), pero no registra pagos ni cambia
 * alumnos, talleres, maestros ni nada mas. Tampoco ve egresos, caja chica,
 * planilla ni usuarios.
 */
class LimitarAsistente
{
    /** Acciones (que guardan algo) que el asistente si puede hacer. */
    const PERMITIDAS = [
        'asistencia.marcar', 'logout', 'pagos.confirmar.submit', 'avisos.descartar', 'periodos.seleccionar',
    ];

    /** Pantallas que el asistente no puede ver. */
    const PROHIBIDAS = [
        'egresos.*', 'caja-chica.*', 'planilla.*', 'usuarios.*', 'pagos.edit',
        'reportes.ingresos-egresos', 'reportes.planilla-maestros', 'reportes.pagos-anual*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! $user->esAsistente()) {
            return $next($request);
        }

        $lectura = $request->isMethod('GET') || $request->isMethod('HEAD');
        $bloqueada = $lectura
            ? $request->routeIs(...self::PROHIBIDAS)
            : ! $request->routeIs(...self::PERMITIDAS);

        if (! $bloqueada) {
            return $next($request);
        }

        $mensaje = $lectura
            ? 'Tu usuario de asistente no tiene acceso a esta sección.'
            : 'Tu usuario de asistente solo puede marcar asistencia y consultar. Para hacer cambios, pídeselo a la administración.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['ok' => false, 'message' => $mensaje], 403);
        }
        if (! $lectura) {
            return back()->with('error', $mensaje);
        }

        return redirect()->route('dashboard')->with('error', $mensaje);
    }
}
