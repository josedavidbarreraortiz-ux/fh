<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $table = 'inventario';
    protected $primaryKey = 'inventario_id';
    public $timestamps = false;
    
    protected $fillable = [
        'producto_id', 'inventario_stock_actual', 'inventario_stock_minimo', 'inventario_stock_maximo',
        'inventario_ubicacion', 'usuario_id', 'observaciones'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'producto_id');
    }

    // Nueva relación para movimientos
    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class, 'producto_id', 'producto_id');
        // O si tienes inventario_id en MovimientoInventario:
        // return $this->hasMany(MovimientoInventario::class, 'inventario_id', 'inventario_id');
    }
}