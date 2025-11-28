<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\TipoPrestamo;
use App\Models\FrecuenciaPago;

class TipoPrestamoFrecuenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🌱 Sembrando relaciones Tipo Préstamo - Frecuencia...');

        // Limpiar tabla pivot
        DB::table('tipo_prestamo_frecuencia')->truncate();

        // Obtener todos los tipos de préstamo
        $tiposPrestamo = TipoPrestamo::all();

        // Obtener frecuencias comunes (las que queremos habilitar por defecto)
        $frecuenciasComunes = FrecuenciaPago::whereIn('codigo', [
            'diario',
            'semanal',
            'quincenal',
            'mensual',
            'bimestral',
            'trimestral',
            'semestral',
            'anual'
        ])->get();

        $contador = 0;

        foreach ($tiposPrestamo as $tipo) {
            $orden = 1;
            
            foreach ($frecuenciasComunes as $frecuencia) {
                // Habilitar solo mensual y quincenal por defecto
                $habilitado = in_array($frecuencia->codigo, ['mensual', 'bimestral','anual']) ? 1 : 0;
                
                DB::table('tipo_prestamo_frecuencia')->insert([
                    'tipo_prestamo_id' => $tipo->id,
                    'frecuencia_pago_id' => $frecuencia->id,
                    'habilitado' => $habilitado,
                    'orden' => $orden++,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $contador++;
            }
            
            $this->command->line("  ✓ {$tipo->nombre}: {$frecuenciasComunes->count()} frecuencias asignadas");
        }

        $this->command->info("✅ {$contador} relaciones creadas exitosamente");
    }
}