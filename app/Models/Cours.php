<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    protected $fillable = [
        'libelle',
        'professeur',
        'volume_horaire',
    ];

    // Relation Many-to-Many avec Etudiant
    public function etudiants()
    {
        return $this->belongsToMany(Etudiant::class, 'cours_etudiant');
    }
}