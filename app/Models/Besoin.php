<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Besoin extends Model
{
    use HasFactory;

    protected $fillable = [
        'citoyen_id',
        'categorie',
        'priorite',
        'description',
        'statut'
    ];

    // Un besoin appartient à un seul citoyen
    public function citoyen()
    {
        return $this->belongsTo(Citoyen::class);
    }
}