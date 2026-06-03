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
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            // Relación con clientes (Llave foránea)
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->string('placa');
            $table->string('marca');
            $table->string('modelo');
            $table->string('foto')->nullable(); // Guardará la ruta de la imagen
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
