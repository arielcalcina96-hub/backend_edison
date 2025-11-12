<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'producto';

    protected $fillable = [
        'nombre',
        'id_categoria',
        'color',
        'descripcion',
        'precio',
        'stock',
        'url_imagen',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
    ];

    // relacion: pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    // relacion: tiene muchas combinaciones de talla
    public function productoTallas()
    {
        return $this->hasMany(ProductoTalla::class, 'id_producto');
    }

    // relacion: pertenece a muchas tallas
    public function tallas()
    {
        return $this->belongsToMany(Talla::class, 'producto_talla', 'id_producto', 'id_talla')
                    ->withPivot('stock');
    }

    // relacion: aparece en muchos pedidos (detalle)
    public function pedidoDetalles()
    {
        return $this->hasMany(PedidoDetalle::class, 'id_producto');
    }

    // relacion: aparece en reservas
    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'id_producto');
    }

    // relacion: aparece en carritos
    public function carritos()
    {
        return $this->hasMany(Carrito::class, 'id_producto');
    }
}
