<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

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

        return redirect('/adminhome')->with('success', 'Utilisateur ajouté avec succès !');
    }

    public function adminHome()
    {
        $bureaux = \App\Models\Bureau::all();
        $grades = \App\Models\Grade::all();
        $filieres = \App\Models\Filiere::all();
        $fonctions = \App\Models\Fonction::all();
        $roles = \App\Models\Role::all();
        return view('adminhome', compact('bureaux', 'grades', 'filieres', 'fonctions', 'roles'));
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'RoleId');
    }
}
