<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        // Récupérer toutes les notifications de l'administrateur connecté
        $notifications = Notification::where('UtilisateurId', Auth::id())
            ->orderBy('DateCreation', 'desc')
            ->with(['utilisateur', 'ticket.materiel'])
            ->get();

        return view('notifications', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('Id', $id)
            ->where('UtilisateurId', Auth::id())
            ->first();

        if ($notification) {
            $notification->Lu = true;
            $notification->save();
        }

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Notification::where('UtilisateurId', Auth::id())
            ->where('Lu', false)
            ->update(['Lu' => true]);

        return response()->json(['success' => true]);
    }

    public function getUnreadCount()
    {
        $count = Notification::where('UtilisateurId', Auth::id())
            ->where('Lu', false)
            ->count();

        return response()->json(['count' => $count]);
    }
} 