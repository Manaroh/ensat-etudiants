<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    /**
     * Champs autorisés pour le mass assignment
     */
    protected $fillable = [
        'user_id',   // 🔗 liaison avec users
        'apogee',
        'nom',
        'prenom',
        'email',
        'telephone',
        'photo',
    ];

    /* =====================================================
     |  RELATIONS ELOQUENT
     ===================================================== */

    /**
     * Relation inverse :
     * Une fiche étudiant appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
