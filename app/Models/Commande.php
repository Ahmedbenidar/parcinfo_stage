<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $table = 'Commandes';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $fillable = ['SourceId', 'DateCommande', 'Reference'];
}