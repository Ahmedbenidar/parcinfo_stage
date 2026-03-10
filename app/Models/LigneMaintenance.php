<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneMaintenance extends Model
{
    protected $table = 'LigneMaintenance';
    public $timestamps = false;
    protected $fillable = ['MaintenanceId', 'MaterielsId'];

    public function materiel() {
        return $this->belongsTo(Materiel::class, 'MaterielsId', 'Id');
    }
    public function maintenance() {
        return $this->belongsTo(Maintenance::class, 'MaintenanceId', 'id');
    }
    public function materiels()
    {
        return $this->hasMany(Materiel::class, 'ligne_commande_id');
    }
   
}