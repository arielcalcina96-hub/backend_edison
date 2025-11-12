<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pedido_detalle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pedido')->constrained('pedido')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_producto')->constrained('producto')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_talla')->constrained('talla')->cascadeOnUpdate()->cascadeOnDelete();
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedido_detalle');
    }
};
