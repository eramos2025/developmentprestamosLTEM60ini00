<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cuota extends Model
{
    protected $table = 'cuotas';

    protected $fillable = [
        'numero_cuotas',
        'descripcion',
        'grupo',
        'orden',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'numero_cuotas' => 'integer',
        'orden' => 'integer'
    ];

    /**
     * Relación con tipos de préstamo
     */
    public function tiposPrestamo(): BelongsToMany
    {
        return $this->belongsToMany(TipoPrestamo::class, 'tipo_prestamo_cuota')
                    ->withPivot('habilitado', 'orden')
                    ->withTimestamps()
                    ->orderBy('tipo_prestamo_cuota.orden');
    }

    /**
     * Scope para cuotas activas
     */
    public function scopeActivas($query)
    {
        return $query->where('activo', true)->orderBy('orden');
    }

    /**
     * Scope para filtrar por grupo
     */
    public function scopePorGrupo($query, $grupo)
    {
        return $query->where('grupo', $grupo);
    }

    /**
     * Scope para ordenar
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
        return $this->descripcion ?? "{$this->numero_cuotas} cuotas";
    }

    /**
     * Obtener el nombre del grupo formateado
     */
    public function getGrupoFormateadoAttribute()
    {
        $grupos = [
            'corto_plazo' => 'Corto Plazo',
            'mediano_plazo' => 'Mediano Plazo',
            'largo_plazo' => 'Largo Plazo'
        ];

        return $grupos[$this->grupo] ?? ucfirst(str_replace('_', ' ', $this->grupo));
    }
}