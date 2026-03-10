<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneCommande extends Model
{
    protected $table = 'LignesCommande';
    public $timestamps = false;
    protected $fillable = ['CommandesId', 'MaterielsId', 'Quantite'];
    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'MaterielsId');
    }
    public function commande()
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }
    public function typeMateriel()
    {
        return $this->belongsTo(TypeMateriel::class, 'type_materiel_id');
    }
    public function materiels()
    {
        return $this->hasMany(Materiel::class, 'ligne_commande_id');
    }
}   