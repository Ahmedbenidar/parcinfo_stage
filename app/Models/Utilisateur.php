<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Utilisateur extends Authenticatable
{
    protected $table = 'Utilisateurs'; // Nom exact de la table dans SQL Server

    protected $primaryKey = 'Id'; // Nom de la clé primaire

    public $timestamps = false; // Désactive les timestamps si non présents dans la table

    // Ajoute ici les champs autorisés à être remplis en masse
    protected $fillable = [
        'Nom', 'Prenom', 'GradeId', 'BureauId', 'FiliereId', 'FonctionId', 'RoleId', 'UserName', 'Password'
    ];

    public function getAuthIdentifierName()
    {
        return 'UserName';
    }

    public function getAuthPassword()
    {
        return $this->Password;
    }

    // Relation avec la table Grade
    public function grade()
    {
        return $this->belongsTo(Grade::class, 'GradeId');
    }

    // Relation avec la table Bureau
    public function bureau()
    {
        return $this->belongsTo(Bureau::class, 'BureauId');
    }

    // Relation avec la table Filière
    public function filiere()
    {
        return $this->belongsTo(Filiere::class, 'FiliereId');
    }

    // Relation avec la table Fonction
    public function fonction()
    {
        return $this->belongsTo(Fonction::class, 'FonctionId');
    }

    // Relation avec les tickets utilisateurs
    public function tickets()
    {
        return $this->hasMany(TicketsUtilisateur::class, 'UtilisateursId');
    }
    public function role()
    {
        return $this->belongsTo(Role::class, 'RoleId');
    }

    // Relation avec les affectations
    public function affectations()
    {
        return $this->hasMany(Affectation::class, 'UtilisateursId');
    }
}
