<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Plaza extends Model
{
    protected $table = 'plaza';
    protected $primaryKey = 'id_plaza';

    protected $fillable = [
        'descripcion',
        'horas_semanales',
        'nivel_academico',
        'salario_mensual',
        'fk_tipo_personal',
        'activa',
    ];

    protected $casts = [
        'horas_semanales' => 'integer',
        'salario_mensual' => 'decimal:2',
        'activa' => 'boolean',
    ];

    /**
     * Relación con TipoPersonal
     */
    public function tipoPersonal(): BelongsTo
    {
        return $this->belongsTo(TipoPersonal::class, 'fk_tipo_personal', 'id_tipo_personal');
    }

    /**
     * Relación con Personal
     */
    public function personal(): HasOne
    {
        return $this->hasOne(Personal::class, 'fk_plaza', 'id_plaza');
    }

    /**
     * Scope para plazas activas
     */
    public function scopeActivas($query)
    {
        return $query->whereRaw('activa = true');
    }

    /**
     * Scope para filtrar por nivel académico
     */
    public function scopePorNivelAcademico($query, $nivel)
    {
        return $query->where('nivel_academico', $nivel);
    }

    /**
     * Scope para filtrar por tipo de personal
     */
    public function scopePorTipoPersonal($query, $tipoId)
    {
        return $query->where('fk_tipo_personal', $tipoId);
    }

    /**
     * Obtener el nombre del tipo de personal
     */
    public function getTipoPersonalNombreAttribute()
    {
        return $this->tipoPersonal?->nombre_tipo ?? 'N/A';
    }
}
