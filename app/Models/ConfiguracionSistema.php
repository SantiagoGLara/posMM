<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracionSistema extends Model
{
    protected $table = 'configuracion_sistema';
    protected $primaryKey = 'id_config';

    protected $fillable = [
        'clave',
        'valor',
        'tipo_dato',
        'descripcion',
        'categoria',
    ];

    /**
     * Obtener valor de configuración por clave
     */
    public static function obtenerValor($clave, $default = null)
    {
        $config = self::where('clave', $clave)->first();

        if (!$config) {
            return $default;
        }

        // Convertir según el tipo de dato
        return match($config->tipo_dato) {
            'integer' => (int) $config->valor,
            'decimal', 'float' => (float) $config->valor,
            'boolean' => filter_var($config->valor, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($config->valor, true),
            default => $config->valor,
        };
    }

    /**
     * Establecer valor de configuración
     */
    public static function establecerValor($clave, $valor, $tipoDato = 'string', $descripcion = null, $categoria = null)
    {
        // Convertir valor según tipo
        $valorGuardar = match($tipoDato) {
            'json' => json_encode($valor),
            'boolean' => $valor ? '1' : '0',
            default => (string) $valor,
        };

        return self::updateOrCreate(
            ['clave' => $clave],
            [
                'valor' => $valorGuardar,
                'tipo_dato' => $tipoDato,
                'descripcion' => $descripcion,
                'categoria' => $categoria,
            ]
        );
    }

    /**
     * Obtener tarifa de honorarios
     */
    public static function obtenerTarifaHonorarios()
    {
        return self::obtenerValor('tarifa_honorarios_por_hora', 60.00);
    }
}
