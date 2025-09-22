<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovimientoInventario extends Model
{
    use HasFactory;

    // Tabla de la BD
    protected $table = 'movimientos_inventario';

    // Primary key
    protected $primaryKey = 'movimiento_id';

    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'producto_id',
        'movimiento_tipo',
        'movimiento_cantidad',
        'movimiento_fecha',
        'movimiento_motivo',
        'user_id',
        'venta_id',
        'movimiento_stock_anterior',
        'movimiento_stock_nuevo'
    ];

    // Casts para tipos de datos
    protected $casts = [
        'movimiento_fecha' => 'date',
        'movimiento_cantidad' => 'integer',
        'movimiento_stock_anterior' => 'integer',
        'movimiento_stock_nuevo' => 'integer',
    ];

    // Relaciones
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id', 'venta_codigo'); // Nota: venta_id referencia a venta_codigo (int)
    }

    // Scope para movimientos por tipo
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('movimiento_tipo', $tipo);
    }

    // Scope para movimientos por fecha
    public function scopePorFecha($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('movimiento_fecha', [$fechaInicio, $fechaFin]);
    }

    // Accesor para tipo legible (con badge class)
    public function getTipoBadgeAttribute()
    {
        return $this->movimiento_tipo === 'ENTRADA' ? 'success' : 'danger';
    }

    // Accesor para diferencia de stock
    public function getDiferenciaStockAttribute()
    {
        return $this->movimiento_stock_nuevo - $this->movimiento_stock_anterior;
    }
}