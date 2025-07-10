<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneReception extends Model
{
    protected $table = 'LigneReceptions';
    public $timestamps = false;
    protected $fillable = ['ReceptionsId', 'MaterielId', 'Quantite'];
}