<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TabuladorSalarial extends Model
{
    protected $table = 'tabulador_salarial';
    protected $primaryKey = 'id_tabulador';

    protected $fillable = [
        'fk_nivel_academico',
        'fk_tipo_personal',
        'salario_base_porhora',
        'vigencia_inicio',
        'vigencia_fin',
        'activo',
    ];

    protected $casts = [
        'salario_base_porhora' => 'decimal:2',
        'vigencia_inicio' => 'date',
        'vigencia_fin' => 'date',
        'activo' => 'boolean',
    ];

    /**
     * Relación con TipoPersonal
     */
    public function tipoPersonal(): BelongsTo
    {
        return $this->belongsTo(TipoPersonal::class, 'fk_tipo_personal', 'id_tipo_personal');
    }

    /**
     * Scope para tabuladores activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para tabuladores vigentes
     */
    public function scopeVigentes($query)
    {
        $hoy = now();
        return $query->where('vigencia_inicio', '<=', $hoy)
                     ->where(function($q) use ($hoy) {
                         $q->whereNull('vigencia_fin')
                           ->orWhere('vigencia_fin', '>=', $hoy);
                     });
    }

    /**
     * Scope para buscar por nivel académico y tipo
     */
    public function scopePorNivelYTipo($query, $nivelAcademico, $tipoPersonal)
    {
        return $query->where('fk_nivel_academico', $nivelAcademico)
                     ->where('fk_tipo_personal', $tipoPersonal);
    }

    /**
     * Calcular salario mensual basado en horas
     */
    public function calcularSalarioMensual($horas)
    {
        return $this->salario_base_porhora * $horas * 4; // 4 semanas por mes
    }
}
