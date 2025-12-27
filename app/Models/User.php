<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Rôles disponibles
     */
    public const ROLE_ADMIN = 'admin';
    public const ROLE_STUDENT = 'student';

    /**
     * Champs autorisés pour le mass assignment
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Champs cachés (sécurité)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts automatiques
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /* =====================================================
     |  MÉTHODES MÉTIER (RÔLES)
     ===================================================== */

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    /* =====================================================
     |  RELATIONS ELOQUENT
     ===================================================== */

    /**
     * Relation 1–1 :
     * Un utilisateur étudiant possède une seule fiche Student
     */
    public function student()
    {
        return $this->hasOne(\App\Models\Student::class);
    }

    /**
     * Relation 1–N :
     * Un utilisateur étudiant possède plusieurs notes
     */
    public function notes()
    {
        return $this->hasMany(\App\Models\Note::class);
    }
}
