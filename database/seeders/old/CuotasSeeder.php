<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CuotasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $cuotas = [
            // Corto plazo (1-6 meses)
            ['numero_cuotas' => 1, 'descripcion' => '1 mes', 'grupo' => 'corto_plazo', 'orden' => 1],
            ['numero_cuotas' => 2, 'descripcion' => '2 meses', 'grupo' => 'corto_plazo', 'orden' => 2],
            ['numero_cuotas' => 3, 'descripcion' => '3 meses', 'grupo' => 'corto_plazo', 'orden' => 3],
            ['numero_cuotas' => 4, 'descripcion' => '4 meses', 'grupo' => 'corto_plazo', 'orden' => 4],
            ['numero_cuotas' => 5, 'descripcion' => '5 meses', 'grupo' => 'corto_plazo', 'orden' => 5],
            ['numero_cuotas' => 6, 'descripcion' => '6 meses', 'grupo' => 'corto_plazo', 'orden' => 6],
            ['numero_cuotas' => 7, 'descripcion' => '7 meses', 'grupo' => 'corto_plazo', 'orden' => 7],
            ['numero_cuotas' => 8, 'descripcion' => '8 meses', 'grupo' => 'corto_plazo', 'orden' => 8],
            ['numero_cuotas' => 9, 'descripcion' => '9 meses', 'grupo' => 'corto_plazo', 'orden' => 9],
            ['numero_cuotas' => 10, 'descripcion' => '10 meses', 'grupo' => 'corto_plazo', 'orden' => 10],
            ['numero_cuotas' => 11, 'descripcion' => '11 meses', 'grupo' => 'corto_plazo', 'orden' => 11],
            
            // Mediano plazo (1-3 años)
            ['numero_cuotas' => 12, 'descripcion' => '12 meses', 'grupo' => 'mediano_plazo', 'orden' => 12],
            ['numero_cuotas' => 13, 'descripcion' => '13 meses', 'grupo' => 'mediano_plazo', 'orden' => 13],
            ['numero_cuotas' => 14, 'descripcion' => '14 meses', 'grupo' => 'mediano_plazo', 'orden' => 14],
            ['numero_cuotas' => 15, 'descripcion' => '15 meses', 'grupo' => 'mediano_plazo', 'orden' => 15],
            ['numero_cuotas' => 16, 'descripcion' => '16 meses', 'grupo' => 'mediano_plazo', 'orden' => 16],
            ['numero_cuotas' => 17, 'descripcion' => '17 meses', 'grupo' => 'mediano_plazo', 'orden' => 17],
            ['numero_cuotas' => 18, 'descripcion' => '18 meses', 'grupo' => 'mediano_plazo', 'orden' => 18],
            ['numero_cuotas' => 19, 'descripcion' => '19 meses', 'grupo' => 'mediano_plazo', 'orden' => 19],
            ['numero_cuotas' => 20, 'descripcion' => '20 meses', 'grupo' => 'mediano_plazo', 'orden' => 20],
            ['numero_cuotas' => 21, 'descripcion' => '21 meses', 'grupo' => 'mediano_plazo', 'orden' => 21],
            ['numero_cuotas' => 22, 'descripcion' => '22 meses', 'grupo' => 'mediano_plazo', 'orden' => 22],
            ['numero_cuotas' => 23, 'descripcion' => '23 meses', 'grupo' => 'mediano_plazo', 'orden' => 23],

            // Mediano plazo (1-3 años)
            //['numero_cuotas' => 18, 'descripcion' => '1 año y medio', 'grupo' => 'mediano_plazo', 'orden' => 8],
            ['numero_cuotas' => 24, 'descripcion' => '2 años', 'grupo' => 'mediano_plazo', 'orden' => 24],
            ['numero_cuotas' => 30, 'descripcion' => '2 años y medio', 'grupo' => 'mediano_plazo', 'orden' => 25],
            ['numero_cuotas' => 36, 'descripcion' => '3 años', 'grupo' => 'mediano_plazo', 'orden' => 26],
            
            // Largo plazo (4+ años)
            ['numero_cuotas' => 48, 'descripcion' => '4 años', 'grupo' => 'largo_plazo', 'orden' => 27],
            ['numero_cuotas' => 60, 'descripcion' => '5 años', 'grupo' => 'largo_plazo', 'orden' => 28],
            ['numero_cuotas' => 72, 'descripcion' => '6 años', 'grupo' => 'largo_plazo', 'orden' => 29],
            ['numero_cuotas' => 84, 'descripcion' => '7 años', 'grupo' => 'largo_plazo', 'orden' => 30],
            ['numero_cuotas' => 96, 'descripcion' => '8 años', 'grupo' => 'largo_plazo', 'orden' => 31],
            ['numero_cuotas' => 120, 'descripcion' => '10 años', 'grupo' => 'largo_plazo', 'orden' => 32],
            ['numero_cuotas' => 180, 'descripcion' => '15 años', 'grupo' => 'largo_plazo', 'orden' => 33],
            ['numero_cuotas' => 240, 'descripcion' => '20 años', 'grupo' => 'largo_plazo', 'orden' => 34],
        ];

        foreach ($cuotas as $cuota) {
            DB::table('cuotas')->insert(array_merge($cuota, [
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
        
        $this->command->info('✓ Se insertaron ' . count($cuotas) . ' opciones de cuotas');
    }
}