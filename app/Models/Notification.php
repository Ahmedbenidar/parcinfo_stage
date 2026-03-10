<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'Notifications';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'UtilisateurId',
        'Type',
        'Titre',
        'Message',
        'DateCreation',
        'Lu',
        'TicketId'
    ];

    // Relation avec l'utilisateur qui a créé la notification
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'UtilisateurId');
    }

    // Relation avec le ticket associé
    public function ticket()
    {
        return $this->belongsTo(TicketsUtilisateur::class, 'TicketId');
    }
} 