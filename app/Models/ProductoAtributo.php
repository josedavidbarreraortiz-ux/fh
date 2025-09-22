<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoAtributo extends Model
{
    public $timestamps = false;
    protected $table = 'producto_atributos';
    
    protected $fillable = [
        'producto_id',
        'atributo_id', 
        'valor_id',
        'valor_texto',
        'valor_numero'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'producto_id');
    }

    public function atributo()
    {
        return $this->belongsTo(Atributo::class, 'atributo_id', 'atributo_id');
    }

    public function valor()
    {
        return $this->belongsTo(AtributoValor::class, 'valor_id', 'valor_id');
    }
}