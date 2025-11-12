<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('producto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->foreignId('id_categoria')
                  ->constrained('categoria')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->string('color', 50)->nullable();
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2)->nullable();
            $table->integer('stock')->default(0); // stock global opcional
            $table->string('url_imagen', 255)->nullable(); // imagen principal
            $table->timestamp('fecha_creacion')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto');
    }
};