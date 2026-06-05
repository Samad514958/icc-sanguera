<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Champs autorisés
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'gender',
        'birth_date',
        'photo',
        'password',
        'status'
    ];

    /**
     * Champs cachés (sécurité)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast automatique des données
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS ICC SANGUERA
    |--------------------------------------------------------------------------
    */

    // FDD où l'utilisateur est membre
    public function fdds()
    {
        return $this->belongsToMany(Fdd::class, 'fdd_user')
            ->withPivot(['status', 'approved_by', 'approved_at'])
            ->withTimestamps();
    }

    // FI où l'utilisateur est membre
    public function fis()
    {
        return $this->belongsToMany(Fi::class, 'fi_user')
            ->withPivot(['status', 'approved_by', 'approved_at'])
            ->withTimestamps();
    }

    // Départements où l'utilisateur est membre
    public function departments()
    {
        return $this->belongsToMany(Department::class, 'department_user')
            ->withPivot(['status', 'approved_by', 'approved_at'])
            ->withTimestamps();
    }

    // Responsabilités (berger, pilote, etc.)
    public function responsibilities()
    {
        return $this->hasMany(Responsibility::class);
    }
}
