<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketsUtilisateur;
use Illuminate\Support\Facades\Auth;

class AdminTicketController extends Controller
{
    public function index()
    {
        session(['tickets_seen' => true]);

        $tickets = \App\Models\TicketsUtilisateur::with(['utilisateur'])
            ->orderBy('DateOuverture', 'desc')
            ->get();

        return view('adminhome', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = TicketsUtilisateur::with(['utilisateur'])->findOrFail($id);
        return view('admin-ticket-detail', compact('ticket'));
    }

    public function getDetail($id)
    {
        $ticket = TicketsUtilisateur::with(['utilisateur'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'ticket' => [
                'Id' => $ticket->Id,
                'Type' => $ticket->Type,
                'Description' => $ticket->Description,
                'Statut' => $ticket->Statut,
                'DateOuverture' => \Carbon\Carbon::parse($ticket->DateOuverture)->format('d/m/Y H:i'),
                'utilisateur' => $ticket->utilisateur ? [
                    'Nom' => $ticket->utilisateur->Nom,
                    'Prenom' => $ticket->utilisateur->Prenom,
                    'UserName' => $ticket->utilisateur->UserName
                ] : null
            ]
        ]);
    }

    public function detail($id)
    {
        $ticket = TicketsUtilisateur::with('utilisateur')->find($id);
        if ($ticket) {
            return response()->json([
                'success' => true,
                'ticket' => $ticket
            ]);
        } else {
            return response()->json([
                'success' => false
            ]);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:Ouvert,En cours,Résolu,Fermé'
        ]);

        $ticket = TicketsUtilisateur::findOrFail($id);
        $ticket->Statut = $request->statut;
        $ticket->save();

        return response()->json([
            'success' => true,
            'message' => 'Statut du ticket mis à jour avec succès !'
        ]);
    }
}