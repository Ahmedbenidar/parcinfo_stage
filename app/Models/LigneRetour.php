<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneRetour extends Model
{
    protected $table = 'LignesRetours';
    public $timestamps = false;
    protected $fillable = ['MaterielId', 'RetoursId', 'Quantite'];
}