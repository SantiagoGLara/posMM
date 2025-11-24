<?php

namespace App\Http\Controllers;

use App\Models\Plaza;
use App\Models\TipoPersonal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlazaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plazas = Plaza::with(['tipoPersonal', 'personal.user'])
            ->latest()
            ->paginate(15);

        return view('plazas.index', compact('plazas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Solo mostrar tipos de personal que requieren plaza (base)
        $tiposPersonal = TipoPersonal::where('nombre_tipo', 'LIKE', '%base%')
            ->orWhere('nombre_tipo', 'LIKE', '%Base%')
            ->get();

        $nivelesAcademicos = ['Licenciatura', 'Maestría', 'Doctorado'];

        return view('plazas.create', compact('tiposPersonal', 'nivelesAcademicos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'descripcion' => ['required', 'string', 'max:255'],
            'horas_semanales' => ['required', 'integer', 'min:4', 'max:40'],
            'nivel_academico' => ['required', 'string', 'in:Licenciatura,Maestría,Doctorado'],
            'salario_mensual' => ['required', 'numeric', 'min:0'],
            'fk_tipo_personal' => ['required', 'exists:tipo_personal,id_tipo_personal'],
            'activa' => ['nullable', 'boolean'],
        ]);

        try {
            Plaza::create($validated);

            return redirect()->route('plazas.index')
                ->with('success', 'Plaza creada exitosamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al crear la plaza: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Plaza $plaza)
    {
        $plaza->load('tipoPersonal');
        return view('plazas.show', compact('plaza'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plaza $plaza)
    {
        // Solo mostrar tipos de personal que requieren plaza (base)
        $tiposPersonal = TipoPersonal::where('nombre_tipo', 'LIKE', '%base%')
            ->orWhere('nombre_tipo', 'LIKE', '%Base%')
            ->get();

        $nivelesAcademicos = ['Licenciatura', 'Maestría', 'Doctorado'];

        return view('plazas.edit', compact('plaza', 'tiposPersonal', 'nivelesAcademicos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plaza $plaza)
    {
        $validated = $request->validate([
            'descripcion' => ['required', 'string', 'max:255'],
            'horas_semanales' => ['required', 'integer', 'min:4', 'max:40'],
            'nivel_academico' => ['required', 'string', 'in:Licenciatura,Maestría,Doctorado'],
            'salario_mensual' => ['required', 'numeric', 'min:0'],
            'fk_tipo_personal' => ['required', 'exists:tipo_personal,id_tipo_personal'],
            'activa' => ['nullable', 'boolean'],
        ]);

        try {
            $plaza->update($validated);

            return redirect()->route('plazas.index')
                ->with('success', 'Plaza actualizada exitosamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al actualizar la plaza: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plaza $plaza)
    {
        try {
            // Verificar si la plaza está asignada a algún empleado
            if ($plaza->personal) {
                return back()->with('error', 'No se puede eliminar esta plaza porque está asignada a ' . $plaza->personal->nombre . '. Primero debes eliminar o reasignar al empleado.');
            }

            $plaza->delete();

            return redirect()->route('plazas.index')
                ->with('success', 'Plaza eliminada exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar la plaza: ' . $e->getMessage());
        }
    }

    /**
     * Toggle active status
     */
    public function toggleActive(Plaza $plaza)
    {
        try {
            $plaza->update(['activa' => !$plaza->activa]);

            $mensaje = $plaza->activa ? 'Plaza activada' : 'Plaza desactivada';
            return redirect()->route('plazas.index')
                ->with('success', $mensaje . ' exitosamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cambiar el estado: ' . $e->getMessage());
        }
    }

    /**
     * Get plazas disponibles por nivel académico y tipo
     * API endpoint para el formulario de registro de empleados
     */
    public function getPlazasDisponibles(Request $request)
    {
        $nivelAcademico = $request->input('nivel_academico');
        $tipoPersonal = $request->input('tipo_personal');
        $personalId = $request->input('personal_id'); // Para edición

        // Obtener IDs de plazas ya ocupadas (excluyendo el empleado actual si está editando)
        $plazasOcupadasQuery = \App\Models\Personal::whereNotNull('fk_plaza');

        if ($personalId) {
            $plazasOcupadasQuery->where('id_personal', '!=', $personalId);
        }

        $plazasOcupadas = $plazasOcupadasQuery->pluck('fk_plaza')->toArray();

        // Obtener plazas disponibles (activas, que cumplan criterios y NO estén ocupadas)
        $plazas = Plaza::activas()
            ->where('nivel_academico', $nivelAcademico)
            ->where('fk_tipo_personal', $tipoPersonal)
            ->whereNotIn('id_plaza', $plazasOcupadas)
            ->with('tipoPersonal')
            ->get();

        return response()->json($plazas);
    }
}
