<?php

namespace App\Http\Controllers;

use App\Models\TipoPrestamo;
use Illuminate\Http\Request;
use App\Models\Catalogo;
use App\Models\Cuota;
use App\Models\FrecuenciaPago;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TipoPrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $tiposprestamos = TipoPrestamo::all();
        return view("admin.tiposprestamos.index", compact('tiposprestamos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.tiposprestamos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $todasFrecuencias = FrecuenciaPago::all();

        $tipoPrestamo = TipoPrestamo::with([
            'frecuenciasHabilitadas'
        ])->findOrFail($id);

        return view('admin.tiposprestamos.show', compact('tipoPrestamo','todasFrecuencias'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TipoPrestamo $tipoPrestamo)
    {
        //

        $datos = $request->all();
        return response()->json($datos);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TipoPrestamo $tipoPrestamo)
    {
        //
    }

    // ========================================
    // MÉTODOS PARA GESTIÓN DE FRECUENCIAS
    // ========================================

    /**
     * Obtener todas las frecuencias con su estado para un tipo de préstamo
     * GET /api/tipo-prestamo/{id}/frecuencias
     */
    public function obtenerFrecuencias($id)
    {
        try {
            $tipoPrestamo = TipoPrestamo::findOrFail($id);
            
            $todasFrecuencias = FrecuenciaPago::activas()->get();
            $frecuenciasAsignadas = $tipoPrestamo->frecuenciasPago()
                                                 ->get()
                                                 ->keyBy('id');
            
            $frecuencias = $todasFrecuencias->map(function($frecuencia) use ($frecuenciasAsignadas) {
                $pivotData = $frecuenciasAsignadas->get($frecuencia->id);
                
                return [
                    'id' => $frecuencia->id,
                    'nombre' => $frecuencia->nombre,
                    'codigo' => $frecuencia->codigo,
                    'dias' => $frecuencia->dias,
                    'meses' => $frecuencia->meses,
                    'factor_anual' => $frecuencia->factor_anual,
                    'descripcion_completa' => $frecuencia->descripcion_completa,
                    'label_detallado' => $frecuencia->label_detallado,
                    'habilitado' => $pivotData ? (bool)$pivotData->pivot->habilitado : false,
                    'orden' => $pivotData ? $pivotData->pivot->orden : 0
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => $frecuencias
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener frecuencias: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar frecuencias de un tipo de préstamo
     * POST /api/tipo-prestamo/{id}/frecuencias
     */
    public function actualizarFrecuencias(Request $request, $id)
    {
        try {
            $tipoPrestamo = TipoPrestamo::findOrFail($id);
            
            $frecuencias = $request->input('frecuencias', []);
            
            // Preparar datos para sync
            $syncData = [];
            foreach ($frecuencias as $frecuenciaId => $data) {
                $syncData[$frecuenciaId] = [
                    'habilitado' => isset($data['habilitado']) && $data['habilitado'] ? 1 : 0,
                    'orden' => $data['orden'] ?? 0,
                    'updated_at' => now()
                ];
            }
            
            // Sincronizar relaciones
            $tipoPrestamo->frecuenciasPago()->sync($syncData);
            
            return response()->json([
                'success' => true,
                'message' => 'Frecuencias actualizadas correctamente',
                'total' => count($syncData),
                'habilitadas' => count(array_filter($syncData, function($item) {
                    return $item['habilitado'] == 1;
                }))
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar frecuencias: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener solo frecuencias habilitadas de un tipo de préstamo
     * GET /api/tipo-prestamo/{id}/frecuencias-habilitadas
     */
    public function obtenerFrecuenciasHabilitadas($id)
    {
        try {
            $tipoPrestamo = TipoPrestamo::findOrFail($id);
            $frecuencias = $tipoPrestamo->frecuenciasHabilitadas()->get();
            
            return response()->json([
                'success' => true,
                'data' => $frecuencias->map(function($frecuencia) {
                    return [
                        'id' => $frecuencia->id,
                        'nombre' => $frecuencia->nombre,
                        'codigo' => $frecuencia->codigo,
                        'dias' => $frecuencia->dias,
                        'meses' => $frecuencia->meses,
                        'factor_anual' => $frecuencia->factor_anual,
                        'descripcion_completa' => $frecuencia->descripcion_completa,
                        'label_detallado' => $frecuencia->label_detallado
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener frecuencias habilitadas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Habilitar/Deshabilitar una frecuencia específica
     * POST /api/tipo-prestamo/{tipoPrestamoId}/frecuencia/{frecuenciaId}/toggle
     */
    public function toggleFrecuencia(Request $request, $tipoPrestamoId, $frecuenciaId)
    {
        try {
            $tipoPrestamo = TipoPrestamo::findOrFail($tipoPrestamoId);
            
            $pivotData = $tipoPrestamo->frecuenciasPago()
                                     ->where('frecuencia_pago_id', $frecuenciaId)
                                     ->first();
            
            if ($pivotData) {
                // Ya existe, cambiar estado
                $nuevoEstado = $pivotData->pivot->habilitado ? 0 : 1;
                $tipoPrestamo->frecuenciasPago()->updateExistingPivot($frecuenciaId, [
                    'habilitado' => $nuevoEstado,
                    'updated_at' => now()
                ]);
            } else {
                // No existe, crear relación
                $maxOrden = $tipoPrestamo->frecuenciasPago()->max('tipo_prestamo_frecuencia.orden') ?? 0;
                $tipoPrestamo->frecuenciasPago()->attach($frecuenciaId, [
                    'habilitado' => 1,
                    'orden' => $maxOrden + 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $nuevoEstado = 1;
            }

            return response()->json([
                'success' => true,
                'habilitado' => (bool)$nuevoEstado,
                'message' => $nuevoEstado ? 'Frecuencia habilitada' : 'Frecuencia deshabilitada'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // MÉTODOS DE UTILIDAD
    // ========================================

    /**
     * Duplicar un tipo de préstamo con sus configuraciones
     */
    public function duplicar($id)
    {
        try {
            DB::beginTransaction();

            $original = TipoPrestamo::with(['frecuenciasPago'])->findOrFail($id);
            
            // Crear copia
            $nuevo = $original->replicate();
            $nuevo->nombre = $original->nombre . ' (Copia)';
            $nuevo->id_usuario_creador = Auth::id();
            $nuevo->id_usuario_modificador = null;
            $nuevo->save();

            // Copiar relaciones de frecuencias
            $frecuencias = [];
            foreach ($original->frecuenciasPago as $frecuencia) {
                $frecuencias[$frecuencia->id] = [
                    'habilitado' => $frecuencia->pivot->habilitado,
                    'orden' => $frecuencia->pivot->orden,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            $nuevo->frecuenciasPago()->sync($frecuencias);

            DB::commit();

            return redirect()
                ->route('tipo-prestamo.edit', $nuevo->id)
                ->with('success', 'Tipo de préstamo duplicado correctamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('tipo-prestamo.index')
                ->with('error', 'Error al duplicar: ' . $e->getMessage());
        }
    }

    /**
     * Obtener estadísticas de un tipo de préstamo
     */
    public function estadisticas($id)
    {
        try {
            $tipoPrestamo = TipoPrestamo::with(['frecuenciasHabilitadas'])->findOrFail($id);

            $stats = [
                'tipo_prestamo' => $tipoPrestamo->nombre,
                'frecuencias_disponibles' => $tipoPrestamo->total_frecuencias_habilitadas,
                'esta_configurado' => $tipoPrestamo->estaConfigurado(),
                'errores_configuracion' => $tipoPrestamo->getErroresConfiguracion(),
                'warnings_configuracion' => $tipoPrestamo->getWarningsConfiguracion(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validar configuración de un tipo de préstamo
     */
    public function validarConfiguracion($id)
    {
        try {
            $tipoPrestamo = TipoPrestamo::findOrFail($id);
            
            $errores = $tipoPrestamo->getErroresConfiguracion();
            $warnings = $tipoPrestamo->getWarningsConfiguracion();
            $valido = count($errores) === 0;

            return response()->json([
                'success' => true,
                'valido' => $valido,
                'errores' => $errores,
                'warnings' => $warnings,
                'frecuencias_habilitadas' => $tipoPrestamo->total_frecuencias_habilitadas,
                'resumen' => $tipoPrestamo->resumen_configuracion
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Habilitar todas las frecuencias para un tipo de préstamo
     */
    public function habilitarTodasFrecuencias($id)
    {
        try {
            $tipoPrestamo = TipoPrestamo::findOrFail($id);
            $frecuencias = FrecuenciaPago::activas()->get();

            $syncData = [];
            $orden = 1;
            foreach ($frecuencias as $frecuencia) {
                $syncData[$frecuencia->id] = [
                    'habilitado' => 1,
                    'orden' => $orden++,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            $tipoPrestamo->frecuenciasPago()->sync($syncData);

            return response()->json([
                'success' => true,
                'message' => 'Todas las frecuencias han sido habilitadas',
                'total' => count($syncData)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Deshabilitar todas las frecuencias para un tipo de préstamo
     */
    public function deshabilitarTodasFrecuencias($id)
    {
        try {
            $tipoPrestamo = TipoPrestamo::findOrFail($id);
            
            // Actualizar todas a deshabilitado
            $tipoPrestamo->frecuenciasPago()->updateExistingPivot(
                $tipoPrestamo->frecuenciasPago()->pluck('frecuencias_pago.id')->toArray(),
                ['habilitado' => 0, 'updated_at' => now()]
            );

            return response()->json([
                'success' => true,
                'message' => 'Todas las frecuencias han sido deshabilitadas'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

}
