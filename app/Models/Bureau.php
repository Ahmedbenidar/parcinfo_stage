<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bureau extends Model
{
    protected $table = 'Bureau';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = ['Num'];

    public function utilisateurs()
    {
        return $this->hasMany(Utilisateur::class, 'BureauId');
    }
}