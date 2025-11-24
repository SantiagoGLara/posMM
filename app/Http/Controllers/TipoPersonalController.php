<?php

namespace App\Http\Controllers;

use App\Models\TipoPersonal;
use Illuminate\Http\Request;

class TipoPersonalController extends Controller
{
    /**
     * Update the work schedule for a specific personnel type.
     */
    public function updateHorario(Request $request, TipoPersonal $tipoPersonal)
    {
        $validated = $request->validate([
            'hora_entrada' => ['nullable', 'date_format:H:i'],
            'hora_salida' => ['nullable', 'date_format:H:i', 'after:hora_entrada'],
        ]);

        try {
            $tipoPersonal->update($validated);

            return back()->with('success', 'Horario actualizado exitosamente para ' . $tipoPersonal->nombre_tipo);
        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar el horario: ' . $e->getMessage());
        }
    }
}
