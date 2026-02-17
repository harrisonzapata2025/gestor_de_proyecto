<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * Atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'photo',
        'status',
        'last_login_at',
    ];

    /**
     * Atributos ocultos al serializar.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts para atributos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
        'status' => 'boolean',
    ];

    /**
     * Relación: el usuario tiene muchos proyectos.
     */
    public function projects()
    {
        return $this->hasMany(Project::class, 'assigned_to');
    }

    /**
     * Accesor: URL completa de la foto del usuario.
     */
    public function getPhotoUrlAttribute(): string
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : asset('images/default-avatar.png');
    }

    /**
     * Scope: usuarios activos.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Mutador: encripta la contraseña automáticamente.
     */
    public function setPasswordAttribute($value)
    {
        if ($value) {
            $this->attributes['password'] = bcrypt($value);
        }
    }

    /**
     * Verifica si el usuario tiene alguno de los roles dados.
     *
     * @param array|string $roles
     * @return bool
     */
    public function hasAnyRoles(array|string $roles): bool
    {
        return $this->hasAnyRole($roles);
    }

    /**
     * Verifica si el usuario tiene todos los roles dados.
     *
     * @param array|string $roles
     * @return bool
     */
    public function hasAllRoles(array|string $roles): bool
    {
        return $this->hasRole($roles);
    }
}