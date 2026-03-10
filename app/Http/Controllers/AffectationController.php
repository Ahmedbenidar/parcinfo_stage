<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Affectation;
use App\Models\Materiel;
use App\Models\Utilisateur;
use App\Models\Commande;
use App\Models\Maintenance;
use Illuminate\Support\Facades\DB;

class AffectationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'utilisateur_id' => 'required|exists:utilisateurs,Id',
            'materiel_ids' => 'required|array',
            'materiel_ids.*' => 'exists:materiels,Id',
            'date_affectation' => 'required|date',
            'date_retour' => 'nullable|date|after_or_equal:date_affectation',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->materiel_ids as $materielId) {
                Affectation::create([
                    'UtilisateursId' => $request->utilisateur_id,
                    'MaterielsId' => $materielId,
                    'DateAffectation' => $request->date_affectation,
                    'Datederetour' => $request->date_retour, // Peut être null
                ]);
                // Optionnel : mettre à jour le statut du matériel (ex: "affecté")
                $materiel = Materiel::find($materielId);
                if ($materiel) {
                    $materiel->Etat = 'affecté';
                    $materiel->save();
                }
            }
            DB::commit();
            return redirect()->to('/adminhome#affectation')->with('success_affectation', 'Matériel(s) affecté(s) avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['Erreur lors de l\'affectation : ' . $e->getMessage()]);
        }
    }

    public function create()
    {
        $materiels = Materiel::where('Etat', 'disponible')->get();
        $types = \App\Models\TypeMateriel::all();
        $commandes = \App\Models\Commande::with(['source', 'lignesCommandes.materiel'])->get();
        $maintenances = \App\Models\Maintenance::with(['source', 'lignesMaintenance.materiel'])->get();
        return view('adminhome', compact('materiels', 'types', 'commandes', 'maintenances'));
    }

    public function showAffectationForm() {
        $materiels = Materiel::where('Etat', 'disponible')->get();
        $utilisateurs = \App\Models\Utilisateur::all();
        $grades = \App\Models\Grade::all();
        $bureaux = \App\Models\Bureau::all();
        $filieres = \App\Models\Filiere::all();
        $fonctions = \App\Models\Fonction::all();
        $sources = \App\Models\Source::all();
        $roles = \App\Models\Role::all();
        $types = \App\Models\TypeMateriel::all();
        $commandes = \App\Models\Commande::all();
        $maintenances = \App\Models\Maintenance::all(); // Ajoute cette ligne
        return view('adminhome', compact(
            'materiels', 'utilisateurs', 'grades', 'bureaux', 'filieres',
            'fonctions', 'sources', 'roles', 'types', 'commandes', 'maintenances'
        ));
    }

    public function destroy($id)
    {
        $affectation = Affectation::findOrFail($id);
        $materiel = Materiel::find($affectation->MaterielsId);

        // Supprimer l'affectation
        $affectation->delete();

        // Remettre le matériel à l'état disponible
        if ($materiel) {
            $materiel->Etat = 'disponible';
            $materiel->save();
        }

        return redirect()->back()->with('success', 'Affectation supprimée et matériel remis à disposition.');
    }
} 