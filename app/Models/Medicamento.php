<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    use HasFactory;

    protected $table = 'medicamentos';

    protected $fillable = [
        'codigo',
        'nombre',
        'principio_activo',
        'presentacion',
        'stock_actual',
        'stock_minimo',
        'precio_unitario',
        'unidad_medida',
        'fecha_caducidad',
        'indicaciones',
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'fecha_caducidad' => 'date',
        'stock_actual' => 'integer',
        'stock_minimo' => 'integer',
    ];

    public function enAlertaStock(): bool
    {
        return $this->stock_actual <= $this->stock_minimo;
    }
}