<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'cliente';

    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
    ];

    // relacion
    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'id_cliente');
    }

    public function carritos()
    {
        return $this->hasMany(Carrito::class, 'id_cliente');
    }

    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'id_cliente');
    }
}
