<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketsUtilisateur extends Model
{
    protected $table = 'TicketsUtilisateurs';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'UtilisateursId', 'Type', 'Description', 'DateOuverture', 'Statut'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'UtilisateursId');
    }
}