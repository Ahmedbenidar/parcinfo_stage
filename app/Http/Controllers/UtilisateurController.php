<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use App\Models\Materiel;
use App\Models\Source;
use App\Models\Utilisateur;
use App\Models\Commande;
use App\Models\Maintenance;
use App\Models\Affectation;
use Illuminate\Support\Facades\DB;

class UtilisateurController extends Controller
{
    // Traite la soumission du formulaire de connexion
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $loginCredentials = [
            'UserName' => $credentials['username'],
            'password' => $credentials['password'],
        ];

        if (Auth::attempt($loginCredentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
         
            if (
                method_exists($user, 'role') &&
                $user->role &&
                trim(strtolower($user->role->Libelle)) === 'admin'
            ) {
                return redirect('/adminhome');
            }
            return redirect('/userhome');
        }

        // Si on arrive ici, c'est que l'utilisateur n'existe pas ou le mot de passe est incorrect
        return back()->with('error', 'Nom d\'utilisateur ou mot de passe incorrect.')->withInput();
    }

    public function storeAdminUser(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'grade' => 'nullable|integer',
            'bureau' => 'nullable|integer',
            'filiere' => 'nullable|integer',
            'fonction' => 'nullable|integer',
            'role' => 'required|integer',
            'username' => 'required|string|max:255|unique:Utilisateurs,UserName',
            'password' => 'required|string|min:6',
        ]);

        $utilisateur = new \App\Models\Utilisateur();
        $utilisateur->Nom = $validated['nom'];
        $utilisateur->Prenom = $validated['prenom'];
        $utilisateur->GradeId = $validated['grade'] ?? null;
        $utilisateur->BureauId = $validated['bureau'] ?? null;
        $utilisateur->FiliereId = $validated['filiere'] ?? null;
        $utilisateur->FonctionId = $validated['fonction'] ?? null;
        $utilisateur->RoleId = $validated['role'];
        $utilisateur->UserName = $validated['username'];
        $utilisateur->Password = bcrypt($validated['password']);
        $utilisateur->save();

        return redirect()->to('/adminhome#addUser')->with('success_add_user', 'Utilisateur ajouté avec succès !');
    }

    public function adminHome()
    {
        $bureaux = \App\Models\Bureau::all();
        $grades = \App\Models\Grade::all();
        $filieres = \App\Models\Filiere::all();
        $fonctions = \App\Models\Fonction::all();
        $roles = \App\Models\Role::all();

        // Liste complète pour la table
        $utilisateurs = Utilisateur::orderBy('Id', 'desc')->get();

        // Les 5 derniers pour le dashboard
        $utilisateursRecents = Utilisateur::orderBy('Id', 'desc')->limit(5)->get();

        // 1. Récupérer les IDs des matériels actuellement affectés (Datederetour NULL)
        $materielsAffectes = Affectation::whereNull('Datederetour')->pluck('MaterielsId')->toArray();

        // 2. Récupérer les matériels qui NE SONT PAS déjà affectés
        $materiels = Materiel::where('Etat', 'disponible')->get();

        $sources = Source::all();
        $types = \App\Models\TypeMateriel::all();
        $commandes = \App\Models\Commande::with(['source', 'lignesCommandes.materiel'])->get();
        $maintenances = \App\Models\Maintenance::with(['source', 'lignesMaintenance.materiel'])->get();
        $tickets = \App\Models\TicketsUtilisateur::with(['utilisateur'])->orderBy('DateOuverture', 'desc')->get();

        $totalUtilisateurs = Utilisateur::count();
        $totalMateriels = Materiel::count();
        $totalCommandes = Commande::count();
        $totalMaintenances = Maintenance::count();

        $affectations = Affectation::with(['utilisateur.bureau', 'materiel'])
            ->orderByDesc('DateAffectation')
            ->take(10) // ou plus selon besoin
            ->get();

        return view('adminhome', compact('bureaux', 'grades', 'filieres', 'fonctions', 'roles', 'utilisateurs', 'materiels', 'sources', 'types', 'commandes', 'maintenances', 'tickets', 'totalUtilisateurs', 'totalMateriels', 'totalCommandes', 'totalMaintenances', 'affectations'));
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'RoleId');
    }

    public function destroy($id)
    {
        $user = \App\Models\Utilisateur::findOrFail($id);
        $user->delete();
        return redirect()->to('/adminhome#userList')->with('success_delete_user', 'Utilisateur supprimé avec succès !');
    }

    public function edit($id)
    {
        $user = \App\Models\Utilisateur::findOrFail($id);
        // Récupère aussi grades, bureaux, etc. si besoin
        return view('edituser', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = \App\Models\Utilisateur::findOrFail($id);

        // Valider les champs
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            // Ajoute ici d'autres validations si besoin
        ]);

        $user->Nom = $request->nom;
        $user->Prenom = $request->prenom;
        $user->UserName = $request->username;
        // Si tu veux modifier le rôle :
        $user->RoleId = $request->role_id;

        $user->save();

        return redirect()->to('/adminhome#userList')->with('success_edit_user', 'Utilisateur modifié avec succès !');
    }
}
