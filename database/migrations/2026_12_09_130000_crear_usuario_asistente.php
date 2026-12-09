<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Usuario para la asistente (rol "asistente"). Solo se crea si no existe;
 * su nombre y contraseña se cambian luego desde el modulo de Usuarios.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('users')->where('email', 'asistente@musicarte.pe')->exists()) {
            return;
        }

        DB::table('users')->insert([
            'name' => 'Asistente',
            'email' => 'asistente@musicarte.pe',
            'password' => '$2y$12$nO/FnOwzPJpZEEXNFR62jerEQ1D3PpDZ4FD76PHx6mk/9KKdPe0o6',
            'role' => 'asistente',
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
    }
};
