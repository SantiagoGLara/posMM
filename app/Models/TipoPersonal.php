<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoPersonal extends Model
{
    protected $table = 'tipo_personal';
    protected $primaryKey = 'id_tipo_personal';

    protected $fillable = [
        'nombre_tipo',
        'caracteristicas_especiales',
        'hora_entrada',
        'hora_salida',
    ];

    // No usar casts automáticos, usar accessors/mutators personalizados

    /**
     * Accessor para caracteristicas_especiales - siempre retorna array
     */
    public function getCaracteristicasEspecialesAttribute()
    {
        // Obtener el valor RAW directamente
        $value = array_key_exists('caracteristicas_especiales', $this->attributes)
            ? $this->attributes['caracteristicas_especiales']
            : null;

        // Si no existe, retornar array vacío
        if ($value === null) {
            return [];
        }

        // Si ya es array, retornarlo
        if (is_array($value)) {
            return $value;
        }

        // Si es string, decodificar JSON
        if (is_string($value)) {
            $decoded = json_decode($value, true);

            // Verificar que la decodificación fue exitosa
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        // En cualquier otro caso, retornar array vacío
        return [];
    }

    /**
     * Mutator para caracteristicas_especiales
     */
    public function setCaracteristicasEspecialesAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['caracteristicas_especiales'] = json_encode($value);
        } else if (is_string($value)) {
            $this->attributes['caracteristicas_especiales'] = $value;
        } else {
            $this->attributes['caracteristicas_especiales'] = json_encode([]);
        }
    }

    /**
     * Relación con Personal
     */
    public function personal(): HasMany
    {
        return $this->hasMany(Personal::class, 'tipo_personal', 'id_tipo_personal');
    }

    /**
     * Obtener solo personal activo de este tipo
     */
    public function personalActivo(): HasMany
    {
        return $this->personal()->where('estado', 'activo');
    }
}
