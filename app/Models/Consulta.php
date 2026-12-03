<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    use HasFactory;

    protected $table = 'consultas';

    protected $fillable = [
        'folio',
        'caballo_id',
        'veterinario_id',
        'fecha',
        'categoria',
        'motivo',
        'diagnostico',
        'tratamiento_indicado',
        'costo',
        'estado',
        'proxima_revision',
        'frec_cardiaca',
        'frec_respiratoria',
        'temperatura',
        'peso',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'proxima_revision' => 'date',
        'costo' => 'decimal:2',
        'temperatura' => 'decimal:1',
        'peso' => 'decimal:2',
    ];

    public function caballo()
    {
        return $this->belongsTo(Caballo::class, 'caballo_id');
    }

    public function veterinario()
    {
        return $this->belongsTo(User::class, 'veterinario_id');
    }
}