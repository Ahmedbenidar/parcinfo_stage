<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* Copie ici tout le CSS de adminhome.blade.php pour garder le même style */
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
        .main-content, .main-content * {
            color: #000 !important;
        }
        /* ... tu peux copier tout le CSS de adminhome ici ... */
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row" style="height: 100vh; min-height: 100vh;">
            <!-- Sidebar utilisateur -->
            <nav class="col-md-2 d-none d-md-block sidebar p-0">
                <div class="logo">
                    <img src="{{ asset('maroc.png') }}" alt="Logo PMP" style="height: 70px; margin-right: 12px;">
                </div>
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('userhome') ? 'active' : '' }}" href="{{ url('/userhome') }}">
                                <i class="fa fa-home"></i> Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('contact-admin') ? 'active' : '' }}" href="{{ route('contact.admin') }}">
                                <i class="fa fa-envelope"></i> Contacter l'admin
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
                    <h2>Accueil</h2>
                    <div>
                        <i class="fa-solid fa-user fa-lg" style="color:#005baa;"></i>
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

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row g-0 m-0">
                        <div class="col-12 p-0">
                            <div class="card bg-gradient shadow border-0" style="background: linear-gradient(90deg, #005baa 0%, #f9b233 100%); color: #fff;">
                                <div class="card-body d-flex justify-content-between align-items-start">
                                    <div>
                                        <h2 class="mb-1">Bienvenue 👋</h2>
                                        <p class="mb-0 fs-5">
                                            Heureux de vous revoir,
                                          
                                        </p>
                                    </div>
                                    <i class="fa-solid fa-gauge-high fa-3x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Tu peux ajouter ici d'autres infos utilisateur si besoin -->
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>