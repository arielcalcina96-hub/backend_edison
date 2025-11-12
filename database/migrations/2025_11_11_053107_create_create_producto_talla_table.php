<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('producto_talla', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_producto')->constrained('producto')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_talla')->constrained('talla')->cascadeOnUpdate()->cascadeOnDelete();
            $table->integer('stock')->default(0);
            $table->unique(['id_producto', 'id_talla']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_talla');
    }
};
