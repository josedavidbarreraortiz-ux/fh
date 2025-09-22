<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'cliente_id';
    public $timestamps = false;
    protected $fillable = [
        'cliente_numero_documento',
        'cliente_email',
        'cliente_telefono',
        'cliente_direccion',
        'user_id' // ← Agregar esta línea
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'cliente_id');
    }



}