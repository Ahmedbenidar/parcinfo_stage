<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Source extends Model
{
    protected $table = 'Sources';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $fillable = ['Nom', 'Contact'];

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'SourcesId');
    }
}