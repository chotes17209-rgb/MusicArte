<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/** Solo lectura: revisa los talleres de Emily (escribe en el log). */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('alumnos')->where('nombre', 'ilike', '%emily%')->get(['id', 'nombre']) as $a) {
            foreach (DB::table('alumno_talleres')->where('alumno_id', $a->id)->orderBy('id')->get() as $t) {
                $clases = DB::table('clases')->where('alumno_taller_id', $t->id)
                    ->selectRaw("estado, count(*) n, min(fecha) desde, max(fecha) hasta")->groupBy('estado')->get();
                $asis = DB::table('asistencias')->join('clases', 'clases.id', '=', 'asistencias.clase_id')
                    ->where('clases.alumno_taller_id', $t->id)
                    ->get(['clases.fecha', 'clases.estado as clase_estado', 'asistencias.estado', 'asistencias.created_at']);
                $pagos = DB::table('pagos')->where('alumno_taller_id', $t->id)->get(['id', 'mes', 'anio', 'monto_total', 'saldo', 'deleted_at']);
                $abonos = DB::table('pago_abonos')->whereIn('pago_id', $pagos->pluck('id'))->get(['pago_id', 'monto', 'created_at']);
                Log::info("EMILY alumno {$a->id} {$a->nombre} taller {$t->id} esp={$t->especialidad_id} maestro={$t->maestro_id} periodo={$t->periodo_id} estado={$t->estado} creado={$t->created_at} act={$t->updated_at}"
                    .' clases='.json_encode($clases).' asistencias='.json_encode($asis).' pagos='.json_encode($pagos).' abonos='.json_encode($abonos));
            }
        }
    }

    public function down(): void
    {
    }
};
