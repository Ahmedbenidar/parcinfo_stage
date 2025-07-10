<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retour extends Model
{
    protected $table = 'Retours';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $fillable = ['SourceId', 'Date', 'Reference'];
}