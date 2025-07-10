<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reception extends Model
{
    protected $table = 'Receptions';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $fillable = ['SourceId', 'CommandeId', 'Date'];
}