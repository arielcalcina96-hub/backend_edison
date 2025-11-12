<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;


Route::get('/test', function () {
    dump('hola');
});



Route::get('/test2', function () {
    return response()->json('holaaa mundo');
});

Route::get('/productos', function () {
    $productos = DB::table('producto')
        ->join('categoria', 'producto.id_categoria', '=', 'categoria.id')
        ->select('producto.*', 'categoria.nombre_categoria as categoria')
        ->get();

    // Añadir tallas manualmente
    foreach ($productos as $p) {
        $p->tallas = DB::table('producto_talla')
            ->join('talla', 'producto_talla.id_talla', '=', 'talla.id')
            ->where('producto_talla.id_producto', $p->id)
            ->select('talla.id', 'talla.tipo_talla', 'talla.numero_talla', 'producto_talla.stock')
            ->get();
    }

    return response()->json($productos);
});


// ruta para obtener un producto por ID
Route::get('/productos/{id}', function ($id) {
    $producto = DB::table('producto')
        ->join('categoria', 'producto.id_categoria', '=', 'categoria.id')
        ->leftJoin('producto_talla', 'producto.id', '=', 'producto_talla.id_producto')
        ->leftJoin('talla', 'producto_talla.id_talla', '=', 'talla.id')
        ->where('producto.id', $id)
        ->select(
            'producto.id',
            'producto.nombre',
            'producto.descripcion',
            'producto.color',
            'producto.precio',
            'producto.stock',
            'producto.url_imagen',
            'categoria.nombre_categoria as categoria',
            DB::raw('JSON_ARRAYAGG(JSON_OBJECT(
                "id_talla", talla.id,
                "tipo_talla", talla.tipo_talla,
                "numero_talla", talla.numero_talla,
                "stock", producto_talla.stock
            )) as tallas')
        )
        ->groupBy(
            'producto.id',
            'producto.nombre',
            'producto.descripcion',
            'producto.color',
            'producto.precio',
            'producto.stock',
            'producto.url_imagen',
            'categoria.nombre_categoria'
        )
        ->first();

    if (!$producto) {
        return response()->json(['error' => 'Producto no encontrado'], 404);
    }

    return response()->json($producto);
});

