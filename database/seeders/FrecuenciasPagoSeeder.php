<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FrecuenciasPagoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $frecuencias = [
            [
                'nombre' => 'Diario',
                'codigo' => 'diario',
                'dias' => 1,
                'meses' => null,
                'factor_anual' => 365.0000,
                'orden' => 1,
                'activo' => 0,
            ],
            [
                'nombre' => 'Semanal',
                'codigo' => 'semanal',
                'dias' => 7,
                'meses' => null,
                'factor_anual' => 52.0000,
                'orden' => 2,
                'activo' => 0,
            ],
            [
                'nombre' => 'Quincenal',
                'codigo' => 'quincenal',
                'dias' => 15,
                'meses' => null,
                'factor_anual' => 24.0000,
                'orden' => 3,
                'activo' => 0,
            ],
            [
                'nombre' => 'Mensual',
                'codigo' => 'mensual',
                'dias' => 30,
                'meses' => 1,
                'factor_anual' => 12.0000,
                'orden' => 4,
                'activo' => 1,
            ],
            [
                'nombre' => 'Bimestral',
                'codigo' => 'bimestral',
                'dias' => 60,
                'meses' => 2,
                'factor_anual' => 6.0000,
                'orden' => 5,
                'activo' => 1,
            ],
            [
                'nombre' => 'Trimestral',
                'codigo' => 'trimestral',
                'dias' => 90,
                'meses' => 3,
                'factor_anual' => 4.0000,
                'orden' => 6,
                'activo' => 1,
            ],
            [
                'nombre' => 'Semestral',
                'codigo' => 'semestral',
                'dias' => 180,
                'meses' => 6,
                'factor_anual' => 2.0000,
                'orden' => 7,
                'activo' => 1,
            ],
            [
                'nombre' => 'Anual',
                'codigo' => 'anual',
                'dias' => 365,
                'meses' => 12,
                'factor_anual' => 1.0000,
                'orden' => 8,
                'activo' => 1,
            ],
        ];

        foreach ($frecuencias as $frecuencia) {
            DB::table('frecuencias_pago')->insert(array_merge($frecuencia, [
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
        
        $this->command->info('✓ Se insertaron ' . count($frecuencias) . ' frecuencias de pago');
    }
}