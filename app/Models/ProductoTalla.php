<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductoTalla extends Model
{
    use HasFactory;

    protected $table = 'producto_talla';

    protected $fillable = [
        'id_producto',
        'id_talla',
        'stock',
    ];

    public $timestamps = false;

    // relacion
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }

    public function talla()
    {
        return $this->belongsTo(Talla::class, 'id_talla');
    }
}
