<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    use HasFactory;
    
    protected $table = 'inventario';
    protected $primaryKey = 'inventario_id';
    public $timestamps = false;

    protected $fillable = [
        'producto_id',
        'inventario_stock_actual',
        'inventario_stock_minimo',
        'inventario_stock_maximo',
        'inventario_ubicacion',
        'inventario_fecha_actualizacion',
        'observaciones'
    ];

    /**
     * Relación uno a uno (inversa) con Producto.
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'producto_id');
    }
}