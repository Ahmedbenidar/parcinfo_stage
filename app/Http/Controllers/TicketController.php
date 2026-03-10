<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketsUtilisateur;
use App\Models\Materiel;
use App\Models\Affectation;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function showContactForm()
    {
        return view('contact-admin');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        $ticket = TicketsUtilisateur::create([
            'UtilisateursId' => Auth::id(),
            'Type' => $request->type,
            'Description' => $request->description,
            'DateOuverture' => now(),
            'Statut' => 'Ouvert'
        ]);

        // Debug: Vérifier que le ticket a été créé
        \Log::info('Ticket créé avec ID: ' . $ticket->Id);

        // Créer une notification pour l'administrateur
        $this->createNotificationForAdmin($ticket);

        return redirect()->route('user.home')->with('success', 'Votre ticket a été envoyé avec succès !');
    }

    private function createNotificationForAdmin($ticket)
    {
        // Récupérer l'utilisateur qui a créé le ticket
        $utilisateur = Auth::user();
        
        // Créer la notification pour tous les administrateurs
        $admins = \App\Models\Utilisateur::whereHas('role', function($query) {
            $query->where('Nom', 'admin');
        })->get();

        foreach ($admins as $admin) {
            Notification::create([
                'UtilisateurId' => $admin->Id,
                'Type' => 'ticket_nouveau',
                'Titre' => 'Nouveau ticket de support',
                'Message' => "Un nouveau ticket a été créé par {$utilisateur->Nom} {$utilisateur->Prenom}",
                'DateCreation' => now(),
                'Lu' => false,
                'TicketId' => $ticket->Id
            ]);
        }
    }
} 