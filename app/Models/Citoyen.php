<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citoyen extends Model
{
    use HasFactory;

    // Autoriser le remplissage de ces champs
    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'telephone',
        'localite',
        'profession'
    ];

    // Un citoyen possède un compte utilisateur (Breeze)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un citoyen peut exprimer plusieurs besoins (Relation 1 à N)
    public function besoins()
    {
        return $this->hasMany(Besoin::class);
    }
}