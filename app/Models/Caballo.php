<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caballo extends Model
{
    use HasFactory;

    protected $table = 'caballos';

    protected $fillable = [
        'nombre',
        'raza',
        'capa',
        'edad_anos',
        'sexo',
        'procedencia',
        'origen_detalle',
        'box',
        'pabellon',
        'microchip',
        'estado',
        'user_id',
        'foto',
    ];

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('images/uploads/' . $this->foto))) {
            return asset('images/uploads/' . $this->foto);
        }
        return '';
    }

    public function propietario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function consultas()
    {
        return $this->hasMany(Consulta::class, 'caballo_id')->orderBy('fecha', 'desc');
    }

    public function tratamientos()
    {
        return $this->hasMany(Tratamiento::class, 'caballo_id')->orderBy('created_at', 'desc');
    }
}