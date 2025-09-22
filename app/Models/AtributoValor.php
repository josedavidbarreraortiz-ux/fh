<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AtributoValor extends Model
{
    public $timestamps = false;
    protected $table = 'atributo_valores';
    protected $primaryKey = 'valor_id';
    
    protected $fillable = ['atributo_id', 'valor'];
}