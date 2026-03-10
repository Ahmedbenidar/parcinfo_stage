<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $table = 'Commandes'; // Respecte la casse exacte de ta table
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'SourcesId',    // correspond à SourcesId dans la table
        'MaterielsId',  // correspond à MaterielsId dans la table
        'Reference',    // correspond à Reference dans la table
        'Quantite',     // correspond à Quantite dans la table
        'Date'          // correspond à Date dans la table
    ];

    public function source()
    {
        return $this->belongsTo(Source::class, 'SourcesId');
    }

    public function lignesCommandes()
    {
        return $this->hasMany(LigneCommande::class, 'CommandesId');
    }
}