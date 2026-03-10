<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Source;
use App\Models\Materiel;
use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\TypeMateriel;
use App\Models\Grade;
use App\Models\Bureau;
use App\Models\Filiere;
use App\Models\Fonction;
use App\Models\Role;
use App\Models\Utilisateur;
use App\Models\Maintenance;

class CommandeController extends Controller
{
    public function create()
    {
        $sources = Source::all();
        $types = TypeMateriel::all();
        $grades = Grade::all();
        $bureaux = Bureau::all();
        $filieres = Filiere::all();
        $fonctions = Fonction::all();
        $roles = Role::all();
        $utilisateurs = Utilisateur::all();
        $materiels = Materiel::all();
        $commandes = Commande::with(['source', 'lignesCommandes.materiel', 'lignesCommandes.materiel.typeMateriel'])
            ->orderBy('Id', 'desc')
            ->get();
        $maintenances = Maintenance::with(['source', 'lignesMaintenance.materiel' ])
            ->orderBy('Id', 'desc')
            ->get();
        
        return view('adminhome', compact(
            'sources', 'types', 'grades', 'bureaux', 'filieres', 'fonctions', 'roles', 'utilisateurs', 'materiels', 'commandes', 'maintenances'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'source_id' => 'required|exists:Sources,Id',
            'type_materiel_id' => 'required|exists:TypesMateriels,Id',
            'nom_materiel' => 'required|string|max:255',
            'quantite' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        // 1. Créer la commande
        $commande = Commande::create([
            'SourcesId' => $request->source_id,
            'Date' => $request->date,
        ]);

        // 2. Créer le matériel
        $materiel = Materiel::create([
            
            'Nom' => $request->nom_materiel,
            'TypeMaterielId' => $request->type_materiel_id,
            'Etat' => 'Nouveau', // ou une valeur par défaut
            'DateAchat' => now(), // ou une date par défaut
            // ... autres champs obligatoires
        ]);

        // 3. Créer la ligne de commande
        LigneCommande::create([
            'CommandesId' => $commande->Id,
            'MaterielsId' => $materiel->Id,
            'Quantite' => $request->quantite,
        ]);

        return redirect()->to('/adminhome#commandeMateriel')->with('success', 'Commande enregistrée avec succès.');
    }
}
