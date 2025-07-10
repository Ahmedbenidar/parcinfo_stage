<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $table = 'Maintenance';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $fillable = ['SourceId', 'DateMaintenance'];
}