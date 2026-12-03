<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tratamiento extends Model
{
    use HasFactory;

    protected $table = 'tratamientos';

    protected $fillable = [
        'caballo_id',
        'veterinario_id',
        'medicamento_id',
        'medicamento_nombre',
        'dosis',
        'via',
        'frecuencia',
        'dias_totales',
        'dias_aplicados',
        'costo_total',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'costo_total' => 'decimal:2',
        'dias_totales' => 'integer',
        'dias_aplicados' => 'integer',
    ];

    public function caballo()
    {
        return $this->belongsTo(Caballo::class, 'caballo_id');
    }

    public function veterinario()
    {
        return $this->belongsTo(User::class, 'veterinario_id');
    }

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class, 'medicamento_id');
    }

    public function getPorcentajeAttribute(): int
    {
        if ($this->dias_totales <= 0) return 0;
        return min(100, (int)(($this->dias_aplicados / $this->dias_totales) * 100));
    }
}