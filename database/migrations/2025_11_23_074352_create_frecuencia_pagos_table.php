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
        Schema::create('frecuencias_pago', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->comment('Mensual, Quincenal, etc.');
            $table->string('codigo', 20)->unique()->comment('mensual, quincenal, etc.');
            $table->integer('dias')->nullable()->comment('Días aproximados entre pagos');
            $table->integer('meses')->nullable()->comment('Meses entre pagos');
            $table->decimal('factor_anual', 10, 4)->comment('Número de pagos al año');
            $table->integer('orden')->default(0)->comment('Orden de visualización');
            $table->tinyInteger('activo')->default(1)->comment('1=activo, 0=inactivo'); // ✅ CORREGIDO
            $table->timestamps();
            
            // Índices
            $table->index('codigo');
            $table->index('activo');
            $table->index('orden');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frecuencias_pago');
    }
};