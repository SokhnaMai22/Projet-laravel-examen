<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = [
        'prenom',
        'nom',
        'email',
        'date_naissance',
    ];

    // Relation Many-to-Many avec Cours
    public function cours()
    {
        return $this->belongsToMany(Cours::class, 'cours_etudiant');
    }
}