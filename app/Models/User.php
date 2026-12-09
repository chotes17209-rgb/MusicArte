<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function esAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function esRecepcion(): bool
    {
        return $this->role === 'recepcion';
    }

    /** Asistente: marca asistencia y consulta; no cambia datos ni registra pagos. */
    public function esAsistente(): bool
    {
        return $this->role === 'asistente';
    }

    public function rolLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Administrador',
            'asistente' => 'Asistente',
            default => 'Recepción',
        };
    }
}
