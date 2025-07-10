<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    protected $table = 'Filière';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = ['Libelle'];

    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class, 'FiliereId');
    }
}