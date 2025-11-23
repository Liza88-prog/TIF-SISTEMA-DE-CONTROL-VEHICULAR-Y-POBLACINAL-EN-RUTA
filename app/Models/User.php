<?php

namespace App\Models;

use App\Models\Rol; // ← Se sigue importando el modelo Rol
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    protected $fillable = [
        'name',
        'email',
        'password',
        // ⭐ CAMBIO 1: Incluir role_id para asignación masiva
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ⭐ CAMBIO 2: Nueva Relación - Uno a Muchos Inversa (Un usuario pertenece a un Rol)
    // Se elimina el método 'roles' (plural, belongsToMany) que dependía de la tabla 'user_rol'.
    public function role()
    {
        // Esto asume que la clave foránea en la tabla 'users' es 'role_id', que es correcto.
        return $this->belongsTo(Rol::class);
    }
    

    // ⭐ CAMBIO 3: Método auxiliar actualizado para usar la relación singular 'role()'
    public function hasRole(string $roleName): bool
    {
        // Verifica si el rol relacionado existe y si su nombre coincide
        return $this->role && $this->role->nombre === $roleName;
    }

    // ⭐ CAMBIO 3: Método auxiliar actualizado para usar la relación singular 'role()'
    public function isAdmin(): bool
    {
        // Verifica si el rol relacionado existe y si su ID es 1
        return $this->role && $this->role->id === 1;
    }

    public function personalControls()
    {
        return $this->hasMany(PersonalControl::class, 'user_id');
    }
    
    // Método auxiliar para obtener el ID de PersonalControl más reciente o principal
    public function getPersonalControlId()
    {
        // Busca el registro de PersonalControl asociado a este usuario
        $control = $this->personalControls()->first(); // Asumimos que necesitamos el primero/principal
        return $control ? $control->id : null;
    }
}