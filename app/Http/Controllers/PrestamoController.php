<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Inversionista;
use App\Models\Prestamo;
use App\Models\TipoPrestamo;
use App\Models\Catalogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $prestamos = Prestamo::all();
        
        return view("admin.prestamos.index", compact('prestamos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Limpiar archivos temporales de intentos anteriores
        session()->forget('temp_files');

        // Cargar catalogos frecuencias
        $frecuencias = Catalogo::where('atributo', 'frecuencia')
            ->where('flag_activo', 1)
            ->get();

        // // Cargar catalogos metodo_calculo
        // $metodo_calculo = Catalogo::where('atributo', 'metodo_calculo')
        //     ->where('flag_activo', 1)
        //     ->get();
        

        // Cargar clientes
        $clientes = Cliente::all();

        // Cargar inversionistas
        $inversionistas = Inversionista::all();

        // Cargar tipos prestamo
        $tiposPrestamo = TipoPrestamo::all();

        // 
        //return view("admin.prestamos.create",compact('clientes','inversionistas'));
        return view("admin.prestamos.create_prestamo",compact('clientes','inversionistas','tiposPrestamo','frecuencias')); //,'metodo_calculo'));
    }


    public function obtenerClienete($id){

         // Cargar cliente con sus archivos relacionados
        $cliente = Cliente::with('archivos', 'referencias')->find($id);
        //
        if(!$cliente){
            return response()->json(['error'=>'Cliente no encontrado']);
        }

        return response()->json($cliente);

        //$cliente = Cliente::find($id);
        //return view('admin.clientes.edit', compact('cliente'));

    }

    public function obtenerInversionista($id){

         // Cargar inversionista con sus archivos relacionados
        $inversionista = Inversionista::with(['cuentas', 'archivos', 'colaterales'])->findOrFail($id);
        //
        if(!$inversionista){
            return response()->json(['error'=>'Inversionista no encontrado']);
        }

        return response()->json($inversionista);

        // Cargar inversionista con sus cuentas / archivos relacionados
        //$inversionista = Inversionista::with(['cuentas', 'archivos', 'colaterales'])->findOrFail($id);
        //return view('admin.inversionistas.edit', compact('inversionista'));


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
    public function show(Prestamo $prestamo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestamo $prestamo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prestamo $prestamo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prestamo $prestamo)
    {
        //
    }

      
    /**
     * Calcular preview del préstamo
     */
    public function calcularPrestamo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'monto_prestamo' => 'required|numeric|min:1',
            'tipo_prestamo_id' => 'required|exists:tipo_prestamos,id',
            'nro_cuotas' => 'required|integer|min:1',
            'tasa_interes' => 'required|numeric|min:1',
            'ganancia_inversionista' => 'required|numeric|min:1',
            'residual' => 'required|numeric|min:1',
            'frecuencia_pago' => 'required|string|in:diario,semanal,quincenal,mensual,bimestral,trimestral,semestral,anual',
            'fecha_prestamo'  => 'required|date', // ← AQUI
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        try {
            $tipoPrestamo = TipoPrestamo::findOrFail($request->tipo_prestamo_id);
            $metodoTipoPrestamo = $tipoPrestamo->metodo_calculo;
            $montoPrestamo = $request->monto_prestamo;
            $nroCuotas = $request->nro_cuotas;
            $frecuenciaPago = $request->frecuencia_pago;
            $tasaInteres = $request->tasa_interes;
            $tasaGanancia = $request->ganancia_inversionista;
            $tasaResidual = $request->residual;
            $fechaDesembolso = $request->fecha_prestamo;

            $cuotaFija = $tipoPrestamo->calcularCuotaFija($montoPrestamo, $nroCuotas, $metodoTipoPrestamo,$frecuenciaPago, $tasaInteres);
            $totalInteres = $tipoPrestamo->calcularTotalInteres($montoPrestamo, $nroCuotas, $metodoTipoPrestamo, $frecuenciaPago, $tasaInteres);
            $montoTotal = $tipoPrestamo->calcularMontoTotal($montoPrestamo, $nroCuotas, $metodoTipoPrestamo, $frecuenciaPago, $tasaInteres);
            $gananciaTotal = $tipoPrestamo->calcularGananciaTotal($montoPrestamo, $nroCuotas, $metodoTipoPrestamo, $frecuenciaPago, $tasaInteres,$tasaGanancia);
            $residualTotal = $tipoPrestamo->calcularResidualTotal($montoPrestamo, $nroCuotas, $metodoTipoPrestamo, $frecuenciaPago, $tasaInteres,$tasaResidual);
            $tablaAmortizacion = $tipoPrestamo->generarTablaAmortizacion($fechaDesembolso,$montoPrestamo, $nroCuotas,$metodoTipoPrestamo,$frecuenciaPago, $tasaInteres,$tasaGanancia,$tasaResidual);

            return response()->json([
                'cuota_fija' => number_format($cuotaFija, 2),
                'total_interes' => number_format($totalInteres, 2),
                //'total_ganancia' => number_format($gananciaTotal, 2),
                //'total_residual' => number_format($residualTotal, 2),
                'monto_total' => number_format($montoTotal, 2),
                'frecuencia' => $metodoTipoPrestamo, //$fechaDesembolso, 
                'tabla_amortizacion' => $tablaAmortizacion,
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
