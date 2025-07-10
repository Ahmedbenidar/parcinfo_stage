<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeMateriel extends Model
{
    protected $table = 'TypesMateriels';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = ['Nom'];

    public function materiels()
    {
        return $this->hasMany(Materiel::class, 'TypeMaterielId');
    }
}