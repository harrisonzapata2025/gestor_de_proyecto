<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'personal_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relaciones
    public function personal()
    {
        return $this->belongsTo(Personal::class);
    }

    // Métodos de autorización
    public function isEspecialista()
    {
        return $this->rol === 'especialista';
    }

    public function isCoordinador()
    {
        return $this->rol === 'coordinador';
    }

    public function isAdmin()
    {
        return $this->rol === 'admin';
    }

    public function canManagePersonal()
    {
        return $this->isCoordinador() || $this->isAdmin();
    }

    public function canApproveVacaciones()
    {
        return $this->isCoordinador() || $this->isAdmin();
    }

    public function canManageVotaciones()
    {
        return $this->isCoordinador() || $this->isAdmin();
    }
}
