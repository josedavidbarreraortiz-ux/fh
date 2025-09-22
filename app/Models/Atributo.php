<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atributo extends Model
{
    public $timestamps = false;
    protected $table = 'atributos';
    protected $primaryKey = 'atributo_id';
    
    protected $fillable = ['atributo_nombre', 'atributo_tipo'];

    public function valores()
    {
        return $this->hasMany(AtributoValor::class, 'atributo_id', 'atributo_id');
    }
}