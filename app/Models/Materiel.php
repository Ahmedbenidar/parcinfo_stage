<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    protected $table = 'Materiels';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = ['Nom', 'TypeMaterielId'];

   
    public function lignesCommande()
    {
        return $this->hasMany(LigneCommande::class, 'MaterielId');
    }
    public function ligneCommande() {
        return $this->belongsTo(LigneCommande::class, 'ligne_commande_id');
    }

    public function typeMateriel() {
        return $this->belongsTo(\App\Models\TypeMateriel::class, 'TypeMaterielId');
    }
    
    public function lignesMaintenance() {
        return $this->hasMany(LigneMaintenance::class, 'MaterielId');
    }
    
    public function affectations() {
        return $this->hasMany(Affectation::class, 'MaterielsId');
    }
}
