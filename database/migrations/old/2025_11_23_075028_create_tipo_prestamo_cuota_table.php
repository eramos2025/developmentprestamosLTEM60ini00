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
        Schema::create('tipo_prestamo_cuota', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->unsignedBigInteger('tipo_prestamo_id'); 
            $table->unsignedBigInteger('cuota_id');

            $table->boolean('habilitado')->default(0)->comment('Si está deshabilitada para este tipo');
            $table->integer('orden')->default(0)->comment('Orden de visualización específico');

            // Índices adicionales
            $table->index('habilitado');
            $table->index('orden');

            // FKs
            $table->foreign('tipo_prestamo_id')->references('id')->on('tipo_prestamos')
                  ->onUpdate('cascade')
                  ->onDelete('cascade')
                  ->comment('Referencia al tipo de préstamo');
            $table->foreign('cuota_id')->references('id')->on('cuotas')
                  ->onUpdate('cascade')
                  ->onDelete('cascade')
                  ->comment('Referencia a la cuota');

            $table->timestamps();

            // Índice único para evitar duplicados
            $table->unique(['tipo_prestamo_id', 'cuota_id'], 'tipo_cuota_unique');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_prestamo_cuota');
    }
};