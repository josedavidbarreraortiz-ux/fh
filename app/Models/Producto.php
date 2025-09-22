<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Se especifica el nombre de la tabla
    protected $table = 'productos';

    // Se especifica el nombre de la clave primaria
    protected $primaryKey = 'producto_id';

    // Se indica que la clave primaria es auto-incremental (es el valor por defecto, pero es buena práctica especificarlo)
    public $incrementing = true;

    // Se especifica el tipo de la clave primaria, ya que no es un entero simple
    protected $keyType = 'int';

    // Se permite la asignación masiva de estos atributos
    protected $fillable = [
        'producto_nombre',
        'producto_codigo_bar',
        'tipo_unidad',
        'producto_precio_venta',
        'producto_marca',
        'producto_estado',
        'foto',
        'categoria_id',
        'especificacion',
        'resumen'
    ];
    
    // Desactiva los timestamps (created_at y updated_at) para esta tabla.
    public $timestamps = false;

    // Relación con la tabla Categoria (uno a muchos)
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Relación con la tabla Inventario (uno a uno)
    public function inventario()
    {
        return $this->hasOne(Inventario::class, 'producto_id', 'producto_id');
    }

    // Relación de muchos a muchos con Atributo (opcional, si la necesitas)
    public function atributos()
    {
        return $this->belongsToMany(Atributo::class, 'producto_atributo_valor', 'producto_id', 'atributo_id');
    }
}
