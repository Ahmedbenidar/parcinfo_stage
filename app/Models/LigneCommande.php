<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneCommande extends Model
{
    protected $table = 'LignesCommande';
    public $timestamps = false;
    protected $fillable = ['CommandesId', 'MaterielId', 'Quantite'];
}