<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('talla', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_talla', 50)->nullable(); // Ej: EU, US, MX
            $table->string('numero_talla', 10)->nullable(); // Ej: 38, 39, 40
            $table->string('descripcion', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('talla');
    }
};
