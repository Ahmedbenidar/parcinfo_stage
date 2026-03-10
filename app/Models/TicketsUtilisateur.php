<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketsUtilisateur extends Model
{
    protected $table = 'TicketsUtilisateurs';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'UtilisateursId',
        'Type',
        'Description',
        'DateOuverture',
        'Statut'
    ];

        // Relation avec l'utilisateur qui a créé le ticket
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'UtilisateurId');
    }

    // Relation avec le matériel concerné
    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'MaterielId');
    }
}