<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use Notifiable, HasApiTokens;

    protected $fillable = [
        'email',
        'password',
        'role_id',
        'userable_type',
        'userable_id',
        'email_verified_at',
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
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function userable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Verificar si el usuario tiene un rol específico
     */
    public function hasRole(string $roleName): bool
    {
        return $this->role && $this->role->nombre === $roleName;
    }

    /**
     * Verificar si el usuario es tutor
     */
    public function esTutor(): bool
    {
        return $this->hasRole('tutor');
    }

    /**
     * Verificar si el usuario es profesor
     */
    public function esProfesor(): bool
    {
        return $this->hasRole('profesor');
    }

    /**
     * Verificar si el usuario es administrador
     */
    public function esAdministrador(): bool
    {
        return $this->hasRole('administrador');
    }

    /**
     * Obtener nombres completos del usuario desde su perfil polimórfico
     */
    public function getNombresAttribute(): ?string
    {
        return $this->userable?->nombres ?? null;
    }

    /**
     * Obtener apellidos completos del usuario desde su perfil polimórfico
     */
    public function getApellidosAttribute(): ?string
    {
        if ($this->userable) {
            $apellidoPaterno = $this->userable->apellido_paterno ?? '';
            $apellidoMaterno = $this->userable->apellido_materno ?? '';
            return trim("$apellidoPaterno $apellidoMaterno");
        }
        return null;
    }
}
