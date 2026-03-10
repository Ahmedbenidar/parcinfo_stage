<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications</title>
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
        .notification-item { border-left: 4px solid #005baa; background: #f8f9fa; margin-bottom: 1rem; padding: 1rem; border-radius: 8px; }
        .notification-item.unread { border-left-color: #dc3545; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .notification-item.unread:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .notification-time { color: #6c757d; font-size: 0.9rem; }
        .notification-title { font-weight: 600; color: #005baa; margin-bottom: 0.5rem; }
        .notification-message { color: #495057; }
        .btn-mark-read { background: #28a745; border: none; border-radius: 6px; padding: 0.25rem 0.5rem; font-size: 0.8rem; }
        .btn-mark-read:hover { background: #218838; }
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
                            <a class="nav-link active" href="{{ route('notifications.index') }}">
                                <i class="fa fa-bell"></i> Notifications
                                @if($notifications->where('Lu', false)->count() > 0)
                                    <span class="badge bg-danger ms-2">{{ $notifications->where('Lu', false)->count() }}</span>
                                @endif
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
                    <h2>Notifications</h2>
                    <div class="d-flex align-items-center">
                        @if($notifications->where('Lu', false)->count() > 0)
                            <button class="btn btn-outline-success me-3" onclick="markAllAsRead()">
                                <i class="fa-solid fa-check-double me-2"></i>Marquer tout comme lu
                            </button>
                        @endif
                        <i class="fa-solid fa-bell fa-lg" style="color:#005baa;"></i>
                    </div>
                </div>
                <div class="main-content">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fa-solid fa-bell me-2"></i>
                                        Boîte de réception
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($notifications->count() > 0)
                                        @foreach($notifications as $notification)
                                            <div class="notification-item {{ !$notification->Lu ? 'unread' : '' }}" id="notification-{{ $notification->Id }}">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="flex-grow-1">
                                                        <div class="notification-title">
                                                            <i class="fa-solid fa-ticket me-2"></i>
                                                            {{ $notification->Titre }}
                                                        </div>
                                                        <div class="notification-message">
                                                            {{ $notification->Message }}
                                                        </div>
                                                        <div class="notification-time mt-2">
                                                            <i class="fa-solid fa-clock me-1"></i>
                                                            {{ \Carbon\Carbon::parse($notification->DateCreation)->format('d/m/Y H:i') }}
                                                        </div>
                                                    </div>
                                                    @if(!$notification->Lu)
                                                        <button class="btn btn-mark-read text-white" onclick="markAsRead({{ $notification->Id }})">
                                                            <i class="fa-solid fa-check"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center py-5">
                                            <i class="fa-solid fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Aucune notification</h5>
                                            <p class="text-muted">Vous n'avez aucune notification pour le moment.</p>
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
    <script>
        function markAsRead(notificationId) {
            fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const notificationElement = document.getElementById(`notification-${notificationId}`);
                    notificationElement.classList.remove('unread');
                    const button = notificationElement.querySelector('.btn-mark-read');
                    if (button) button.remove();
                    
                    // Mettre à jour le compteur
                    updateNotificationCount();
                }
            });
        }

        function markAllAsRead() {
            fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Marquer toutes les notifications comme lues visuellement
                    document.querySelectorAll('.notification-item.unread').forEach(item => {
                        item.classList.remove('unread');
                        const button = item.querySelector('.btn-mark-read');
                        if (button) button.remove();
                    });
                    
                    // Mettre à jour le compteur
                    updateNotificationCount();
                }
            });
        }

        function updateNotificationCount() {
            fetch('/notifications/unread-count')
            .then(response => response.json())
            .then(data => {
                const badge = document.querySelector('.badge');
                if (data.count > 0) {
                    if (badge) {
                        badge.textContent = data.count;
                    } else {
                        const navLink = document.querySelector('.nav-link.active');
                        navLink.innerHTML += `<span class="badge bg-danger ms-2">${data.count}</span>`;
                    }
                } else {
                    if (badge) badge.remove();
                }
            });
        }
    </script>
</body>
</html> 