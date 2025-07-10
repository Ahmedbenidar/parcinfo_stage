<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affectation extends Model
{
    protected $table = 'Affectations';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'UtilisateurId', 'MaterielId', 'DateAffectation', 'DateRetour'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'UtilisateurId');
    }

    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'MaterielId');
    }
}