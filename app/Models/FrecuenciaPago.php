<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FrecuenciaPago extends Model
{
    protected $table = 'frecuencias_pago';

    protected $fillable = [
        'nombre',
        'codigo',
        'dias',
        'meses',
        'factor_anual',
        'orden',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',  // Laravel convierte tinyint (0/1) a boolean automáticamente
        'dias' => 'integer',
        'meses' => 'integer',
        'factor_anual' => 'decimal:4',
        'orden' => 'integer'
    ];

    /**
     * Relación con tipos de préstamo
     */
    public function tiposPrestamo(): BelongsToMany
    {
        return $this->belongsToMany(
            TipoPrestamo::class,
            'tipo_prestamo_frecuencia',
            'frecuencia_pago_id',
            'tipo_prestamo_id'
        )
        ->withPivot('habilitado', 'orden')
        ->withTimestamps()
        ->orderBy('tipo_prestamo_frecuencia.orden');
    }

    public function scopeActivasTotal($query)
    {
        return $query->orderBy('orden');
    }


    /**
     * Scope para frecuencias activas
     */
    public function scopeActivas($query)
    {
        return $query->where('activo', 1)->orderBy('orden');
    }

    /**
     * Scope para ordenar por orden
     */
    public function scopeOrdenadas($query)
    {
        return $query->orderBy('orden');
    }

    /**
     * Obtener descripción completa
     */
    public function getDescripcionCompletaAttribute()
    {
        return "{$this->nombre} ({$this->factor_anual} pagos/año)";
    }

    /**
     * Obtener label con información detallada
     */
    public function getLabelDetalladoAttribute()
    {
        $label = $this->nombre . " - " . $this->factor_anual . " pagos/año";
        
        if ($this->dias) {
            $label .= " (Cada {$this->dias} días)";
        } elseif ($this->meses) {
            $label .= " (Cada {$this->meses} " . ($this->meses == 1 ? 'mes' : 'meses') . ")";
        }
        
        return $label;
    }

    /**
     * Contar tipos de préstamo que usan esta frecuencia
     */
    public function getTotalTiposPrestamoAttribute()
    {
        return $this->tiposPrestamo()
                    ->wherePivot('habilitado', 1)
                    ->count();
    }

    /**
     * Calcular número de cuotas según plazo en meses
     */
    public function calcularCuotas($plazoMeses)
    {
        return round(($plazoMeses / 12) * $this->factor_anual);
    }

    /**
     * Obtener el código de estado
     */
    public function getEstadoBadgeAttribute()
    {
        return $this->activo 
            ? '<span class="badge bg-success">Activo</span>' 
            : '<span class="badge bg-secondary">Inactivo</span>';
    }
}