<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fonction extends Model
{
    protected $table = 'Fonction';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = ['Libelle'];

    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class, 'FonctionId');
    }
}