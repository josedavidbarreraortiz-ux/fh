<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // Para integración con Spatie Permission

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relaciones personalizadas basadas en tu BD
    public function cliente()
    {
        return $this->hasOne(Cliente::class, 'user_id');
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class, 'user_id');
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class, 'user_id');
    }

    public function inventarios()
    {
        return $this->hasMany(Inventario::class, 'user_id');
    }

    // Scope para usuarios activos (email_verified_at no null)
    public function scopeActivos($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    // Accesor para rol principal (si usas Spatie)
    public function getRolPrincipalAttribute()
    {
        return $this->roles->first()?->name ?? 'Sin rol';
    }

    // Accesor para estado de verificación
    public function getVerificadoAttribute()
    {
        return $this->email_verified_at ? 'Verificado' : 'Pendiente';
    }
}
