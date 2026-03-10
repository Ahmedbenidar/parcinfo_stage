<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affectation extends Model
{
    protected $table = 'Affectations';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'UtilisateursId', 'MaterielsId', 'DateAffectation', 'Datederetour'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'UtilisateursId');
    }

    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'MaterielsId');
    }
}