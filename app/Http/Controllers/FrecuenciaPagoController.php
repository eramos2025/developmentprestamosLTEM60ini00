<?php

namespace App\Http\Controllers;

use App\Models\FrecuenciaPago;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FrecuenciaPagoController extends Controller
{
    /**
     * Listado de frecuencias de pago
     */
    public function index()
    {
        $frecuencias = FrecuenciaPago::withCount([
            'tiposPrestamo as tipos_activos' => function($query) {
                $query->wherePivot('habilitado', 1);
            }
        ])
        ->ordenadas()
        ->paginate(15);

        return view('frecuencias-pago.index', compact('frecuencias'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('frecuencias-pago.create');
    }

    /**
     * Guardar nueva frecuencia
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:50',
            'codigo' => [
                'required',
                'string',
                'max:20',
                'unique:frecuencias_pago,codigo',
                'regex:/^[a-z_]+$/'
            ],
            'dias' => 'nullable|integer|min:1|max:365',
            'meses' => 'nullable|integer|min:1|max:12',
            'factor_anual' => 'required|numeric|min:0.01|max:365',
            'orden' => 'nullable|integer|min:0',
            'activo' => 'nullable|in:0,1'
        ], [
            'nombre.required' => 'El nombre es obligatorio',
            'codigo.required' => 'El código es obligatorio',
            'codigo.unique' => 'Este código ya existe',
            'codigo.regex' => 'El código solo puede contener letras minúsculas y guiones bajos',
            'factor_anual.required' => 'El factor anual es obligatorio',
            'factor_anual.min' => 'El factor anual debe ser mayor a 0',
        ]);

        // Calcular orden automático si no se proporciona
        if (!$request->filled('orden')) {
            $validated['orden'] = FrecuenciaPago::max('orden') + 1;
        }

        // Asegurar que activo sea 1 o 0
        $validated['activo'] = $request->has('activo') ? 1 : 0;

        FrecuenciaPago::create($validated);

        return redirect()
            ->route('frecuencias-pago.index')
            ->with('success', 'Frecuencia de pago creada correctamente');
    }

    /**
     * Mostrar detalles de una frecuencia
     */
    public function show($id)
    {
        $frecuencia = FrecuenciaPago::with([
            'tiposPrestamo' => function($query) {
                $query->wherePivot('habilitado', 1);
            }
        ])->findOrFail($id);

        return view('frecuencias-pago.show', compact('frecuencia'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        $frecuencia = FrecuenciaPago::findOrFail($id);
        return view('admin.frecuenciapago.edit', compact('frecuencia'));
    }

    /**
     * Actualizar frecuencia
     */
    public function update(Request $request, $id)
    {
        $frecuencia = FrecuenciaPago::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:50',
            'codigo' => [
                'required',
                'string',
                'max:20',
                Rule::unique('frecuencias_pago', 'codigo')->ignore($id),
                'regex:/^[a-z_]+$/'
            ],
            'dias' => 'nullable|integer|min:1|max:365',
            'meses' => 'nullable|integer|min:1|max:12',
            'factor_anual' => 'required|numeric|min:0.01|max:365',
            'orden' => 'nullable|integer|min:0',
            'activo' => 'nullable|in:0,1'
        ], [
            'nombre.required' => 'El nombre es obligatorio',
            'codigo.required' => 'El código es obligatorio',
            'codigo.unique' => 'Este código ya existe',
            'codigo.regex' => 'El código solo puede contener letras minúsculas y guiones bajos',
            'factor_anual.required' => 'El factor anual es obligatorio',
        ]);

        // Asegurar que activo sea 1 o 0
        $validated['activo'] = $request->has('activo') ? 1 : 0;

        $frecuencia->update($validated);

        return redirect()
            ->route('frecuencias-pago.index')
            ->with('success', 'Frecuencia de pago actualizada correctamente');
    }

    /**
     * Cambiar estado activo/inactivo
     */
    public function toggleActivo($id)
    {
        try {
            $frecuencia = FrecuenciaPago::findOrFail($id);
            $frecuencia->activo = $frecuencia->activo ? 0 : 1;
            $frecuencia->save();

            $estado = $frecuencia->activo ? 'activada' : 'desactivada';

            return response()->json([
                'success' => true,
                'activo' => (bool)$frecuencia->activo,
                'message' => "Frecuencia {$estado} correctamente"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar el estado: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar frecuencia
     */
    public function destroy($id)
    {
        try {
            $frecuencia = FrecuenciaPago::findOrFail($id);
            
            // Verificar si está en uso
            $tiposAsociados = $frecuencia->tiposPrestamo()
                                        ->wherePivot('habilitado', 1)
                                        ->count();
            
            if ($tiposAsociados > 0) {
                return redirect()
                    ->route('frecuencias-pago.index')
                    ->with('error', "No se puede eliminar. Está asociada a {$tiposAsociados} tipo(s) de préstamo.");
            }
            
            $frecuencia->delete();

            return redirect()
                ->route('frecuencias-pago.index')
                ->with('success', 'Frecuencia de pago eliminada correctamente');
                
        } catch (\Exception $e) {
            return redirect()
                ->route('frecuencias-pago.index')
                ->with('error', 'Error al eliminar la frecuencia: ' . $e->getMessage());
        }
    }

    /**
     * Reordenar frecuencias
     */
    public function reordenar(Request $request)
    {
        $request->validate([
            'orden' => 'required|array',
            'orden.*' => 'required|integer|exists:frecuencias_pago,id'
        ]);

        try {
            foreach ($request->orden as $index => $id) {
                FrecuenciaPago::where('id', $id)->update(['orden' => $index + 1]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Orden actualizado correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al reordenar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Obtener frecuencias activas para select
     */
    public function apiActivas()
    {
        $frecuencias = FrecuenciaPago::activas()->get()->map(function($frecuencia) {
            return [
                'id' => $frecuencia->id,
                'nombre' => $frecuencia->nombre,
                'codigo' => $frecuencia->codigo,
                'factor_anual' => $frecuencia->factor_anual,
                'descripcion_completa' => $frecuencia->descripcion_completa,
                'label_detallado' => $frecuencia->label_detallado
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $frecuencias
        ]);
    }

    /**
     * Calcular cuotas según frecuencia y plazo
     */
    public function calcularCuotas(Request $request, $id)
    {
        $request->validate([
            'plazo_meses' => 'required|integer|min:1'
        ]);

        try {
            $frecuencia = FrecuenciaPago::findOrFail($id);
            $numeroCuotas = $frecuencia->calcularCuotas($request->plazo_meses);

            return response()->json([
                'success' => true,
                'numero_cuotas' => $numeroCuotas,
                'frecuencia' => $frecuencia->nombre,
                'plazo_meses' => $request->plazo_meses
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al calcular cuotas: ' . $e->getMessage()
            ], 500);
        }
    }
}