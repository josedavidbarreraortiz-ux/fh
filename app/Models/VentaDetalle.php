<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaDetalle extends Model
{
    protected $table = 'venta_detalle';
    protected $primaryKey = 'venta_detalle_id';
    public $incrementing = true; // ← AGREGAR ESTA LÍNEA
    protected $keyType = 'int';  // ← AGREGAR ESTA LÍNEA
    public $timestamps = false;

    protected $fillable = [
        // 'venta_detalle_id', ← QUITAR ESTA LÍNEA (no debe estar en fillable)
        'venta_detalle_cantidad',
        'venta_detalle_precio_venta',
        'venta_detalle_iva',
        'venta_detalle_descripcion',
        'venta_codigo',
        'producto_id',
        'subtotal'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'producto_id');
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_codigo', 'venta_codigo');
    }
}