<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contacter l'Admin</title>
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
        .form-control, .form-select { border-radius: 12px; border: 2px solid #e9ecef; padding: 12px 16px; }
        .form-control:focus, .form-select:focus { border-color: #005baa; box-shadow: 0 0 0 0.2rem rgba(0, 91, 170, 0.25); }
        .btn-primary { background: #005baa; border: none; border-radius: 12px; padding: 12px 24px; font-weight: 500; }
        .btn-primary:hover { background: #004a8c; }
        .btn-secondary { background: #6c757d; border: none; border-radius: 12px; padding: 12px 24px; font-weight: 500; }
        .btn-secondary:hover { background: #5a6268; }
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
                            <a class="nav-link" href="{{ url('/userhome') }}">
                                <i class="fa fa-home"></i> Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ url('/contact-admin') }}">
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
                    <h2>Contacter l'Administrateur</h2>
                    <div>
                        <i class="fa-solid fa-envelope fa-lg" style="color:#005baa;"></i>
                    </div>
                </div>
                <div class="main-content">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fa-solid fa-ticket me-2"></i>
                                        Nouveau Ticket de Support
                                    </h5>
                                </div>
                                <div class="card-body p-4">
                                    @if(session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fa-solid fa-check-circle me-2"></i>
                                            {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    @endif

                                    @if($errors->any())
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fa-solid fa-exclamation-triangle me-2"></i>
                                            Veuillez corriger les erreurs suivantes :
                                            <ul class="mb-0 mt-2">
                                                @foreach($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    @endif

                                    <form action="{{ route('ticket.store') }}" method="POST">
                                        @csrf
                                        
                                        <div class="mb-4">
                                            <label for="type" class="form-label fw-bold">
                                                <i class="fa-solid fa-tag me-2"></i>Type de problème
                                            </label>
                                            <select class="form-select" id="type" name="type" required>
                                                <option value="">Sélectionnez le type de problème</option>
                                                <option value="Panne matérielle">Panne matérielle</option>
                                                <option value="Problème logiciel">Problème logiciel</option>
                                                <option value="Problème réseau">Problème réseau</option>
                                                <option value="Problème d'impression">Problème d'impression</option>
                                                <option value="Problème de connexion">Problème de connexion</option>
                                                <option value="Autre">Autre</option>
                                            </select>
                                        </div>



                                        <div class="mb-4">
                                            <label for="description" class="form-label fw-bold">
                                                <i class="fa-solid fa-comment me-2"></i>Description du problème
                                            </label>
                                            <textarea class="form-control" id="description" name="description" rows="6" 
                                                      placeholder="Décrivez en détail le problème que vous rencontrez..." required></textarea>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <a href="{{ url('/userhome') }}" class="btn btn-secondary">
                                                <i class="fa-solid fa-arrow-left me-2"></i>Retour
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fa-solid fa-paper-plane me-2"></i>Envoyer le ticket
                                            </button>
                                        </div>
                                    </form>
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