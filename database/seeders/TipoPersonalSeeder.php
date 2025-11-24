<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoPersonal;

class TipoPersonalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tiposPersonal = [
            [
                'nombre_tipo' => 'Docente base',
                'caracteristicas_especiales' => json_encode([
                    'requiere_plaza' => true,
                    'tipo_contrato' => 'base',
                    'descripcion' => 'Personal docente con plaza base asignada'
                ])
            ],
            [
                'nombre_tipo' => 'Docente por honorarios',
                'caracteristicas_especiales' => json_encode([
                    'requiere_plaza' => false,
                    'tipo_contrato' => 'honorarios',
                    'pago_por_hora' => true,
                    'descripcion' => 'Personal docente contratado por honorarios'
                ])
            ],
            [
                'nombre_tipo' => 'Administrativo base',
                'caracteristicas_especiales' => json_encode([
                    'requiere_plaza' => true,
                    'tipo_contrato' => 'base',
                    'descripcion' => 'Personal administrativo con plaza base asignada'
                ])
            ],
            [
                'nombre_tipo' => 'Administrativo por honorarios',
                'caracteristicas_especiales' => json_encode([
                    'requiere_plaza' => false,
                    'tipo_contrato' => 'honorarios',
                    'pago_por_hora' => true,
                    'descripcion' => 'Personal administrativo contratado por honorarios'
                ])
            ],
        ];

        foreach ($tiposPersonal as $tipo) {
            TipoPersonal::updateOrCreate(
                ['nombre_tipo' => $tipo['nombre_tipo']],
                $tipo
            );
        }

        $this->command->info('Tipos de personal creados exitosamente.');
    }
}
