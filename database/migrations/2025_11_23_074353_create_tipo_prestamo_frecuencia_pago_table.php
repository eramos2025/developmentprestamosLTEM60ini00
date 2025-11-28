<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tipo_prestamo_frecuencia', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->unsignedBigInteger('tipo_prestamo_id'); 
            $table->unsignedBigInteger('frecuencia_pago_id');

            // Índices adicionales
            $table->tinyInteger('habilitado')->default(1)->comment('1=habilitado, 0=deshabilitado'); // ✅ CORREGIDO
            $table->integer('orden')->default(0)->comment('Orden de visualización específico');

            // FKs
            $table->foreign('tipo_prestamo_id')->references('id')->on('tipo_prestamos')
                  ->onUpdate('cascade')
                  ->onDelete('cascade')
                  ->comment('Referencia al tipo de préstamo');
            $table->foreign('frecuencia_pago_id')->references('id')->on('frecuencias_pago')
                  ->onUpdate('cascade')
                  ->onDelete('cascade')
                  ->comment('Referencia a la frecuencia de pago');


            $table->timestamps();

            // Índice único para evitar duplicados
            $table->unique(['tipo_prestamo_id', 'frecuencia_pago_id'], 'tipo_frecuencia_unique');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_prestamo_frecuencia');
    }
};