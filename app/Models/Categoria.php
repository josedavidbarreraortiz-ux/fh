<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categoria';
    protected $primaryKey = 'categoria_id';
    public $incrementing = true; // Indica que categoria_id es auto-incremental
    public $timestamps = false; // No usas created_at/updated_at

    protected $fillable = ['categoria_nombre', 'parent_id', 'descripcion', 'estado'];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_id', 'categoria_id');
    }

    public function parent()
    {
        return $this->belongsTo(Categoria::class, 'parent_id', 'categoria_id');
    }

    public function children()
    {
        return $this->hasMany(Categoria::class, 'parent_id', 'categoria_id');
    }
}   