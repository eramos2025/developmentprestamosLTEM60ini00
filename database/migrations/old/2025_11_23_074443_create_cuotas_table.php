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
        Schema::create('cuotas', function (Blueprint $table) {
            $table->id();
            $table->integer('numero_cuotas')->unique()->comment('Cantidad de cuotas: 6, 12, 18, etc.');
            $table->string('descripcion', 100)->nullable()->comment('Ej: "6 meses", "1 año"');
            $table->string('grupo', 50)->nullable()->comment('corto_plazo, mediano_plazo, largo_plazo');
            $table->integer('orden')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
            
            // Índices
            $table->index('numero_cuotas');
            $table->index('activo');
            $table->index('grupo');
            $table->index('orden');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuotas');
    }
};