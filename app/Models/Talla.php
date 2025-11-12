<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Talla extends Model
{
    use HasFactory;

    protected $table = 'talla';

    protected $fillable = [
        'tipo_talla',
        'numero_talla',
        'descripcion',
    ];

    // relaciion: una talla pertenece a muchos productos por de producto_talla
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_talla', 'id_talla', 'id_producto')
                    ->withPivot('stock');
    }
}
