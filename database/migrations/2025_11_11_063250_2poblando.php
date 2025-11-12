<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {

        // NUEVOS PRODUCTOS
        DB::table('producto')->insert([
            [
                'nombre' => 'Zapatilla Deportivo Runner Pro',
                'id_categoria' => 2,
                'color' => 'Blanco',
                'descripcion' => 'Zapatillas de alto rendimiento para running diario.',
                'precio' => 450.00,
                'stock' => 20,
                'url_imagen' => 'https://example.com/images/runner-pro.jpg'
            ],
            [
                'nombre' => 'Zapato Formal Negro Elegance',
                'id_categoria' => 1,
                'color' => 'Negro',
                'descripcion' => 'Zapatos formales de cuero, perfectos para oficina.',
                'precio' => 600.00,
                'stock' => 15,
                'url_imagen' => 'https://example.com/images/formal-elegance.jpg'
            ],
            [
                'nombre' => 'Sandalia Playa Comfort',
                'id_categoria' => 2,
                'color' => 'Azul',
                'descripcion' => 'Sandalias cómodas y frescas para verano.',
                'precio' => 180.00,
                'stock' => 25,
                'url_imagen' => 'https://example.com/images/sandalia-comfort.jpg'
            ],
        ]);

        // NUEVO STOCK POR TALLA
        DB::table('producto_talla')->insert([
            ['id_producto' => 5, 'id_talla' => 1, 'stock' => 5],
            ['id_producto' => 5, 'id_talla' => 2, 'stock' => 5],
            ['id_producto' => 5, 'id_talla' => 3, 'stock' => 5],
            ['id_producto' => 6, 'id_talla' => 2, 'stock' => 4],
            ['id_producto' => 6, 'id_talla' => 3, 'stock' => 4],
            ['id_producto' => 7, 'id_talla' => 3, 'stock' => 6],
            ['id_producto' => 7, 'id_talla' => 4, 'stock' => 6],
        ]);
    }

    public function down(): void
    {
        DB::table('producto_talla')->whereIn('id_producto', [5,6,7])->delete();
        DB::table('producto')->whereIn('id', [5,6,7])->delete();
        DB::table('categoria')->whereIn('id', [5,6,7])->delete();
    }
};
