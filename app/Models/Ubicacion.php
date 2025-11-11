<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ubicacion extends Model
{
    use HasFactory;

    protected $table = 'ubicacion';
    protected $primaryKey = 'ubicacion_id';
    public $timestamps = false;

    protected $fillable = [
        'ubicacion_cod',
        'ubicacion_nombre',
        'ubicacion_tipo',
        'ubicacion_bodega',
        'pasillo',
        'estante',
        'nivel',
        'capacidad',
        'ubicacion_estado',
        'ubicacion_descripcion'
    ];

    protected $casts = [
        'ubicacion_estado' => 'boolean',
        'pasillo' => 'integer',
        'estante' => 'integer',
        'nivel' => 'integer'
    ];

    // Scopes para consultas comunes
    public function scopeActivas($query)
    {
        return $query->where('ubicacion_estado', 1);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('ubicacion_tipo', $tipo);
    }

    public function scopePorBodega($query, $bodega)
    {
        return $query->where('ubicacion_bodega', $bodega);
    }

    // Relaciones (si las necesitas más adelante)
    public function inventarios()
    {
        return $this->hasMany(Inventario::class, 'ubicacion_id', 'ubicacion_id');
    }

    // Accessor para mostrar ubicación completa
    public function getUbicacionCompletaAttribute()
    {
        $partes = [];
        
        if ($this->ubicacion_bodega) {
            $partes[] = "Bodega: {$this->ubicacion_bodega}";
        }
        
        if ($this->pasillo) {
            $partes[] = "Pasillo: {$this->pasillo}";
        }
        
        if ($this->estante) {
            $partes[] = "Estante: {$this->estante}";
        }
        
        if ($this->nivel) {
            $partes[] = "Nivel: {$this->nivel}";
        }

        return !empty($partes) ? implode(' - ', $partes) : $this->ubicacion_nombre;
    }

    // Método para verificar si está activa
    public function estaActiva()
    {
        return $this->ubicacion_estado == 1;
    }
}