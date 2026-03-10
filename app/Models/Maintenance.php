<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $table = 'Maintenance';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $fillable = ['SourcesId', 'DateMaintenance'];

    public function lignesMaintenance() {
        return $this->hasMany(LigneMaintenance::class, 'MaintenanceId', 'id');
    }
    public function source() {
        return $this->belongsTo(\App\Models\Source::class, 'SourcesId');
    }

    public function materiel() {
        return $this->belongsTo(Materiel::class, 'MaterielId', 'Id');
    }
}