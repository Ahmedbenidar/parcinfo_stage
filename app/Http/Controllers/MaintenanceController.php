<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Source;
use App\Models\Materiel;
use App\Models\Maintenance;
use App\Models\LigneMaintenance;
use App\Models\Commande;

class MaintenanceController extends Controller
{
    public function create()
    {
        $sources = Source::all();
        $materiels = Materiel::all();
        $types = \App\Models\TypeMateriel::all();
        $commandes = \App\Models\Commande::with(['source', 'lignesCommandes.materiel'])->get();
        $maintenances = Maintenance::with(['source', 'lignesMaintenance.materiel'])->get();

        return view('adminhome', compact('sources', 'materiels', 'types', 'commandes', 'maintenances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'source_id' => 'required|exists:Sources,Id',
            'materiel_id' => 'required|exists:Materiels,Id',
            'date' => 'required|date',
        ]);

        // 1. Créer la maintenance
        $maintenance = Maintenance::create([
            'SourcesId' => $request->source_id,
            'DateMaintenance' => $request->date,
        ]);

        

        // 2. Créer la ligne de maintenance avec l'ID du matériel choisi et l'ID de la maintenance créée
        LigneMaintenance::create([
            'MaintenanceId' => $maintenance->Id,      // ID de la maintenance créée à l'étape 1
            'MaterielsId' => $request->materiel_id,   // ID du matériel choisi dans le formulaire
        ]);

        return redirect()->to('/adminhome#maintenanceMateriel')->with('success_maintenance', 'Maintenance envoyée avec succès !');
    }
   
}