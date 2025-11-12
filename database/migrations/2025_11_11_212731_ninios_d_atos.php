<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // NUEVOS PRODUCTOS - Zapatos para niños (categoria id 3)
        DB::table('producto')->insert([
            [
                'nombre' => 'Zapatilla Niño Speedster',
                'id_categoria' => 3,
                'color' => 'Rojo',
                'descripcion' => 'Zapatillas deportivas cómodas para niños, ideales para el colegio y juegos.',
                'precio' => 250.00,
                'stock' => 30,
                'url_imagen' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSAYoGHXcWmHSs3Cn0JbRosndiQ1hR_WluSmQ&s'
            ],
            [
                'nombre' => 'Zapato Escolar Formal Kids',
                'id_categoria' => 3,
                'color' => 'Negro',
                'descripcion' => 'Zapatos formales resistentes para niños, perfectos para uniformes escolares.',
                'precio' => 320.00,
                'stock' => 20,
                'url_imagen' => 'https://m.media-amazon.com/images/I/61t0ocmJV7L._AC_UY900_.jpg'
            ],
            [
                'nombre' => 'Sandalia Niño Summer Fun',
                'id_categoria' => 3,
                'color' => 'Azul',
                'descripcion' => 'Sandalias ligeras y frescas para niños, ideales para verano y juegos al aire libre.',
                'precio' => 180.00,
                'stock' => 25,
                'url_imagen' => 'https://image.made-in-china.com/202f0j00qYCbJMLIEkro/New-Summer-Children-DIY-Wear-Resistant-Soft-Sole-Non-Slip-Men-s-and-Women-s-Treasure-Croc-Shoes-Outdoor-Dual-Purpose-Sandals.webp'
            ],
        ]);

        
        // NUEVO STOCK POR TALLA (Tallas infantiles 20–30 EU)
        $tallas_infantiles = range(6, 16);

        foreach ($tallas_infantiles as $talla) {
            // Zapatilla Niño Speedster (producto_id 8)
            DB::table('producto_talla')->insert([
                'id_producto' => 8,
                'id_talla' => $talla,
                'stock' => 5
            ]);

            // Zapato Escolar Formal Kids (producto_id 9)
            DB::table('producto_talla')->insert([
                'id_producto' => 9,
                'id_talla' => $talla,
                'stock' => 4
            ]);

            // Sandalia Niño Summer Fun (producto_id 10)
            DB::table('producto_talla')->insert([
                'id_producto' => 10,
                'id_talla' => $talla,
                'stock' => 6
            ]);
        }
    }

    

    public function down(): void
    {
        // Eliminar stock por talla
        DB::table('producto_talla')->whereIn('id_producto', [8,9,10])->delete();
        // Eliminar productos
        DB::table('producto')->whereIn('id', [8,9,10])->delete();
    }
};
