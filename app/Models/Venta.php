<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';
    protected $primaryKey = 'venta_codigo';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $casts = [
        'venta_fecha' => 'date', // Convierte el string a Carbon
        'venta_total' => 'decimal:2',
    ];

    protected $fillable = [
        'venta_codigo',
        'venta_fecha',
        'venta_hora',
        'venta_total',
        'cliente_id',
        'metodo_pago_id',
        'user_id',
        'cantidad'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function metodoPago()
    {
        return $this->belongsTo(MetodoPago::class, 'metodo_pago_id');
    }

    public function detalles()
    {
        return $this->hasMany(VentaDetalle::class, 'venta_codigo', 'venta_codigo');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}