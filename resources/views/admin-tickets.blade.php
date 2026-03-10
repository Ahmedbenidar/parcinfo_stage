<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Boîte de réception - Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        html, body { height: 100%; min-height: 100vh; }
        .container-fluid, .row { height: 100vh; min-height: 100vh; }
        .sidebar { height: 100vh; min-height: 100vh; display: flex; flex-direction: column; background: #002147; box-shadow: 2px 0 8px rgba(0,0,0,0.04); padding-top: 2rem; overflow-y: auto; }
        .sidebar .logo { display: flex; align-items: center; justify-content: center; margin-bottom: 2rem; }
        .sidebar .logo span { color: #f9b233; font-size: 1.7rem; font-weight: bold; letter-spacing: 2px; }
        .sidebar .nav-link { color: #fff; font-size: 1.1rem; border-radius: 8px; margin-bottom: 0.5rem; display: flex; align-items: center; transition: background 0.2s, color 0.2s; }
        .sidebar .nav-link i { margin-right: 10px; font-size: 1.2rem; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { background: #f9b233; color: #002147; }
        .main-header { background: #fff; border-radius: 0 0 18px 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 1.2rem 2rem 1rem 2rem; margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; }
        .main-header h2 { color: #002147; font-weight: 600; margin: 0; font-size: 1.5rem; }
        .main-content { padding: 0 2rem 2rem 2rem; }
        .card { border-radius: 18px; box-shadow: 0 4px 16px rgba(0,0,0,0.07); border: none; }
        .card-header { border-radius: 18px 18px 0 0; background: #005baa; color: #fff; font-weight: 500; font-size: 1.15rem; }
        .logout-btn-wrapper { margin-top: auto; width: 90%; display: flex; justify-content: center; }
        .main-content, .main-content * { color: #000 !important; }
        .ticket-item { border-left: 4px solid #005baa; background: #f8f9fa; margin-bottom: 1rem; padding: 1rem; border-radius: 8px; transition: all 0.3s; }
        .ticket-item:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }
        .ticket-item.urgent { border-left-color: #dc3545; background: #fff5f5; }
        .ticket-item.resolu { border-left-color: #28a745; background: #f8fff9; }
        .ticket-time { color: #6c757d; font-size: 0.9rem; }
        .ticket-title { font-weight: 600; color: #005baa; margin-bottom: 0.5rem; }
        .ticket-description { color: #495057; margin-bottom: 0.5rem; }
        .status-badge { font-size: 0.8rem; padding: 0.25rem 0.5rem; border-radius: 12px; }
        .status-ouvert { background: #fff3cd; color: #856404; }
        .status-encours { background: #cce5ff; color: #004085; }
        .status-resolu { background: #d4edda; color: #155724; }
        .status-ferme { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row" style="height: 100vh; min-height: 100vh;">
            <!-- Sidebar admin -->
            <nav class="col-md-2 d-none d-md-block sidebar p-0">
                <div class="logo">
                    <img src="{{ asset('maroc.png') }}" alt="Logo PMP" style="height: 70px; margin-right: 12px;">
                </div>
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.home') }}">
                                <i class="fa fa-home"></i> Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.tickets.index') }}">
                                <i class="fa-solid fa-ticket"></i> Tickets
                                @if($tickets->where('Statut', 'Ouvert')->count() > 0)
                                    <span class="badge bg-danger ms-2">{{ $tickets->where('Statut', 'Ouvert')->count() }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('notifications.index') }}">
                                <i class="fa-solid fa-bell"></i> Notifications
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="logout-btn-wrapper">
                    <form action="{{ route('logout') }}" method="POST" class="w-100">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </nav>
            <!-- Contenu principal -->
            <main class="col-md-10 ms-sm-auto px-0 main-content-area">
                <div class="main-header">
                    <h2>Boîte de réception - Tickets</h2>
                    <div class="d-flex align-items-center">
                        <span class="badge bg-primary me-3">
                            <i class="fa-solid fa-ticket me-1"></i>
                            {{ $tickets->count() }} tickets
                        </span>
                        <i class="fa-solid fa-inbox fa-lg" style="color:#005baa;"></i>
                    </div>
                </div>
                <div class="main-content">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fa-solid fa-ticket me-2"></i>
                                        Tous les tickets reçus
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($tickets->count() > 0)
                                        @foreach($tickets as $ticket)
                                            <div class="ticket-item {{ $ticket->Statut == 'Résolu' ? 'resolu' : ($ticket->Statut == 'Ouvert' ? 'urgent' : '') }}" id="ticket-{{ $ticket->Id }}">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <div class="ticket-title">
                                                                <i class="fa-solid fa-ticket me-2"></i>
                                                                Ticket #{{ $ticket->Id }} - {{ $ticket->Type }}
                                                            </div>
                                                            <span class="status-badge status-{{ strtolower($ticket->Statut) }}">
                                                                {{ $ticket->Statut }}
                                                            </span>
                                                        </div>
                                                        <div class="ticket-description">
                                                            <strong>Utilisateur :</strong> 
                                                            {{ $ticket->utilisateur ? $ticket->utilisateur->Nom . ' ' . $ticket->utilisateur->Prenom : 'Utilisateur inconnu' }}
                                                        </div>
                                                        <div class="ticket-description">
                                                            <strong>Description :</strong> {{ Str::limit($ticket->Description, 150) }}
                                                        </div>
                                                        <div class="ticket-time mt-2">
                                                            <i class="fa-solid fa-clock me-1"></i>
                                                            {{ \Carbon\Carbon::parse($ticket->DateOuverture)->format('d/m/Y H:i') }}
                                                        </div>
                                                    </div>
                                                    <div class="ms-3">
                                                        <a href="{{ route('admin.tickets.show', $ticket->Id) }}" class="btn btn-outline-primary btn-sm">
                                                            <i class="fa-solid fa-eye"></i> Voir
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center py-5">
                                            <i class="fa-solid fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Aucun ticket</h5>
                                            <p class="text-muted">Aucun ticket n'a été reçu pour le moment.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 