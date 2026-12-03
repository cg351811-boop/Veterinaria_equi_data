<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'admin', 'medico', 'propietario'
        'telefono',
        'rancho',
        'ciudad',
        'cedula',
        'avatar',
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

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMedico(): bool
    {
        return $this->role === 'medico' || $this->role === 'admin';
    }

    public function isPropietario(): bool
    {
        return $this->role === 'propietario';
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && file_exists(public_path('images/uploads/' . $this->avatar))) {
            return asset('images/uploads/' . $this->avatar);
        }
        return '';
    }

    public function caballos()
    {
        return $this->hasMany(Caballo::class, 'user_id');
    }

    public function consultasRealizadas()
    {
        return $this->hasMany(Consulta::class, 'veterinario_id');
    }
}