<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('carrito', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_cliente')->constrained('cliente')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_producto')->constrained('producto')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_talla')->constrained('talla')->cascadeOnUpdate()->cascadeOnDelete();
            $table->integer('cantidad');
            $table->timestamp('fecha_agregado')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrito');
    }
};
