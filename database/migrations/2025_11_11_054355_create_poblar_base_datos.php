<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // CATEGORÍAS
        DB::table('categoria')->insert([
            ['nombre_categoria' => 'Hombre', 'tipo_menu' => 'Calzado', 'activo' => true],
            ['nombre_categoria' => 'Mujer', 'tipo_menu' => 'Calzado', 'activo' => true],
            ['nombre_categoria' => 'Infantil', 'tipo_menu' => 'Calzado', 'activo' => true],
        ]);

        // TALLAS
        DB::table('talla')->insert([
            ['tipo_talla' => 'EU', 'numero_talla' => '38', 'descripcion' => 'Talla europea 38'],
            ['tipo_talla' => 'EU', 'numero_talla' => '39', 'descripcion' => 'Talla europea 39'],
            ['tipo_talla' => 'EU', 'numero_talla' => '40', 'descripcion' => 'Talla europea 40'],
            ['tipo_talla' => 'EU', 'numero_talla' => '41', 'descripcion' => 'Talla europea 41'],
            ['tipo_talla' => 'EU', 'numero_talla' => '42', 'descripcion' => 'Talla europea 42'],
        ]);

        // TALLAS INFANTILES
        DB::table('talla')->insert([
            ['tipo_talla' => 'EU', 'numero_talla' => '20', 'descripcion' => 'Talla infantil 20'],
            ['tipo_talla' => 'EU', 'numero_talla' => '21', 'descripcion' => 'Talla infantil 21'],
            ['tipo_talla' => 'EU', 'numero_talla' => '22', 'descripcion' => 'Talla infantil 22'],
            ['tipo_talla' => 'EU', 'numero_talla' => '23', 'descripcion' => 'Talla infantil 23'],
            ['tipo_talla' => 'EU', 'numero_talla' => '24', 'descripcion' => 'Talla infantil 24'],
            ['tipo_talla' => 'EU', 'numero_talla' => '25', 'descripcion' => 'Talla infantil 25'],
            ['tipo_talla' => 'EU', 'numero_talla' => '26', 'descripcion' => 'Talla infantil 26'],
            ['tipo_talla' => 'EU', 'numero_talla' => '27', 'descripcion' => 'Talla infantil 27'],
            ['tipo_talla' => 'EU', 'numero_talla' => '28', 'descripcion' => 'Talla infantil 28'],
            ['tipo_talla' => 'EU', 'numero_talla' => '29', 'descripcion' => 'Talla infantil 29'],
            ['tipo_talla' => 'EU', 'numero_talla' => '30', 'descripcion' => 'Talla infantil 30'],
        ]);

        // PRODUCTOS
        DB::table('producto')->insert([
            [
                'nombre' => 'Zapatilla Running Air Max',
                'id_categoria' => 1,
                'color' => 'Negro',
                'descripcion' => 'Zapatillas deportivas ligeras con cámara de aire.',
                'precio' => 420.00,
                'stock' => 25,
                'url_imagen' => 'https://static.runnea.com/images/202502/nike-vomero-18-zapatillas-running-400x400x90xX.jpg?1'
            ],
            [
                'nombre' => 'Botín Cuero Café Clásico',
                'id_categoria' => 2,
                'color' => 'Café',
                'descripcion' => 'Botines de cuero genuino para uso formal.',
                'precio' => 560.50,
                'stock' => 18,
                'url_imagen' => 'https://i5.walmartimages.com/asr/950c8b94-ea69-4a68-aaa0-e1c42ac9adde.5d8dd96189b25a8de01dfcd3eed429bd.jpeg'
            ],
            [
                'nombre' => 'Sandalia Casual Mujer',
                'id_categoria' => 2,
                'color' => 'Beige',
                'descripcion' => 'Sandalias cómodas de verano para uso diario.',
                'precio' => 199.99,
                'stock' => 30,
                'url_imagen' => 'https://www.16hrs.cl/143670/sandalia-casual-16-hrs.jpg'
            ],
            [
                'nombre' => 'Mocasín Urbano Azul',
                'id_categoria' => 1,
                'color' => 'Azul Marino',
                'descripcion' => 'Mocasines urbanos de gamuza suave.',
                'precio' => 310.00,
                'stock' => 22,
                'url_imagen' => 'https://http2.mlstatic.com/D_NQ_NP_618632-MLM81637798799_122024-O-zapato-mocasin-casual-hombre-flexi-409403-azul.webp'],
        ]);

        // PRODUCTO_TALLA (stock por talla)
        DB::table('producto_talla')->insert([
            ['id_producto' => 1, 'id_talla' => 1, 'stock' => 5],
            ['id_producto' => 1, 'id_talla' => 2, 'stock' => 5],
            ['id_producto' => 1, 'id_talla' => 3, 'stock' => 5],
            ['id_producto' => 2, 'id_talla' => 3, 'stock' => 6],
            ['id_producto' => 2, 'id_talla' => 4, 'stock' => 6],
            ['id_producto' => 3, 'id_talla' => 2, 'stock' => 10],
            ['id_producto' => 3, 'id_talla' => 3, 'stock' => 10],
            ['id_producto' => 4, 'id_talla' => 3, 'stock' => 5],
            ['id_producto' => 4, 'id_talla' => 4, 'stock' => 5],
        ]);

        // cLIENTES
        DB::table('cliente')->insert([
            ['nombre' => 'Carlos Ruiz', 'correo' => 'carlos@gmail.com', 'telefono' => '71234567'],
            ['nombre' => 'María López', 'correo' => 'maria@gmail.com', 'telefono' => '78901234'],
            ['nombre' => 'Javier Soto', 'correo' => 'javier@gmail.com', 'telefono' => '76543210'],
        ]);

        // rESERVAS
        DB::table('reserva')->insert([
            ['id_cliente' => 1, 'id_producto' => 1, 'id_talla' => 2, 'cantidad' => 1],
            ['id_cliente' => 2, 'id_producto' => 3, 'id_talla' => 3, 'cantidad' => 2],
        ]);

        // CARRITO
        DB::table('carrito')->insert([
            ['id_cliente' => 1, 'id_producto' => 2, 'id_talla' => 4, 'cantidad' => 1],
            ['id_cliente' => 2, 'id_producto' => 4, 'id_talla' => 3, 'cantidad' => 1],
        ]);

        // PEDIDOS
        DB::table('pedido')->insert([
            ['id_cliente' => 1, 'total' => 980.50],
            ['id_cliente' => 2, 'total' => 199.99],
        ]);

        // PEDIDO_DETALLE
        DB::table('pedido_detalle')->insert([
            ['id_pedido' => 1, 'id_producto' => 1, 'id_talla' => 2, 'cantidad' => 1, 'precio_unitario' => 420.00],
            ['id_pedido' => 1, 'id_producto' => 2, 'id_talla' => 3, 'cantidad' => 1, 'precio_unitario' => 560.50],
            ['id_pedido' => 2, 'id_producto' => 3, 'id_talla' => 3, 'cantidad' => 1, 'precio_unitario' => 199.99],
        ]);
    }

    public function down(): void
    {
        DB::table('pedido_detalle')->truncate();
        DB::table('pedido')->truncate();
        DB::table('carrito')->truncate();
        DB::table('reserva')->truncate();
        DB::table('cliente')->truncate();
        DB::table('producto_talla')->truncate();
        DB::table('producto')->truncate();
        DB::table('talla')->truncate();
        DB::table('categoria')->truncate();
    }
};
