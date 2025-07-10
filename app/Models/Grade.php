<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $table = 'Grade';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = ['Libelle'];

    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class, 'GradeId');
    }
}