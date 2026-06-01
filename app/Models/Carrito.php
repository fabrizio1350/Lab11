<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    use HasFactory;

    protected $table = 'carritos';
    protected $fillable = ['user_id', 'id_producto', 'cantidad'];

    /**
     * Un ítem del carrito pertenece a un producto
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    /**
     * Un ítem del carrito pertenece a un usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
