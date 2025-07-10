<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneMaintenance extends Model
{
    protected $table = 'LigneMaintenance';
    public $timestamps = false;
    protected $fillable = ['MaintenanceId', 'MaterielId'];
}