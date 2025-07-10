<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    protected $table = 'Materiels';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Nom', 'TypeMaterielId', 'Etat', 'DateAchat', 'Garantie', 'NumeroSerie', 'QteStock', 'SeuilAlerte'
    ];

    public function type()
    {
        return $this->belongsTo(TypeMateriel::class, 'TypeMaterielId');
    }
}
