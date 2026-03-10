<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        html, body {
            height: 100%;
            min-height: 100vh;
        }
        .container-fluid, .row {
            height: 100vh;
            min-height: 100vh;
        }
        .sidebar {
            height: 100vh;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #002147;
            box-shadow: 2px 0 8px rgba(0,0,0,0.04);
            padding-top: 2rem;
            overflow-y: auto; /* rend la sidebar scrollable si besoin */
        }
        .sidebar .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .sidebar .logo span {
            color: #f9b233;
            font-size: 1.7rem;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .sidebar .nav-link {
            color: #fff;
            font-size: 1.1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: #f9b233;
            color: #002147;
        }
        .main-header {
            background: #fff;
            border-radius: 0 0 18px 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 1.2rem 2rem 1rem 2rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .main-header h2 {
            color: #002147;
            font-weight: 600;
            margin: 0;
            font-size: 1.5rem;
        }
        .main-content {
            padding: 0 2rem 2rem 2rem;
        }
        .card {
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.07);
            border: none;
        }
        .card-header {
            border-radius: 18px 18px 0 0;
            background: #005baa;
            color: #fff;
            font-weight: 500;
            font-size: 1.15rem;
        }
        .form-label {
            color: #002147;
            font-weight: 500;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #dbe2ef;
        }
        .btn-primary {
            background: #f9b233;
            color: #002147;
            border: none;
            font-weight: 600;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s;
        }
        .btn-primary:hover {
            background: #002147;
            color: #f9b233;
        }
        .alert-success {
            border-radius: 8px;
        }
        /* --- Formulaire stylé --- */
        .styled-form {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            padding: 2.5rem 2rem 2rem 2rem;
            max-width: 600px;
            margin: 0 auto;
        }
        .styled-form .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        .styled-form .form-label {
            font-size: 1.05rem;
            margin-bottom: 0.4rem;
            color: #005baa;
        }
        .styled-form .input-icon {
            position: absolute;
            left: 14px;
            top: 0;
            height: 100%;
            display: flex;
            align-items: center;
            color: #005baa;
            font-size: 1.15rem;
            pointer-events: none;
        }
        .styled-form .form-control, .styled-form .form-select {
            padding-left: 2.5rem;
            border-radius: 8px;
            border: 1.5px solid #dbe2ef;
            box-shadow: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #f5f6fa;
        }
        .styled-form .form-control:focus, .styled-form .form-select:focus {
            border-color: #005baa;
            box-shadow: 0 0 0 2px #f9b23333;
            background: #fff;
        }
        .styled-form .btn-primary {
            width: 100%;
            padding: 0.7rem 0;
            font-size: 1.1rem;
            letter-spacing: 1px;
            margin-top: 0.5rem;
        }
        .styled-form .btn-primary:active {
            transform: scale(0.98);
        }
        @media (max-width: 991.98px) {
            .sidebar { min-height: auto; }
            .main-header, .main-content { padding: 1rem; }
        }
        @media (max-width: 600px) {
            .styled-form { padding: 1.2rem 0.5rem; }
        }
        .logout-btn-wrapper {
            margin-top: auto;
            width: 90%;
            display: flex;
            justify-content: center;
        }
        .main-content-area {
            display: flex;
            flex-direction: column;
            height: 100vh;
            min-height: 100vh;
        }
        .main-content {
            flex: 1 1 auto;
            overflow-y: auto;
            padding-bottom: 2rem;
             
        }
        .dashboard-footer {
            background: #fff;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.04);
            padding: 1rem 2rem;
            text-align: right;
        }
        #dashboardSection, #dashboardSection .card, #dashboardSection .list-group-item {
            color: #222 !important;
        }
        .main-content {
            padding-top: 0.5rem !important; /* ou 0 si tu veux coller en haut */
        }
        #dashboardSection .card.bg-gradient .card-body {
            padding-top: 0.3rem !important;
            padding-bottom: 0.3rem !important;
        }
        .main-header {
            margin-bottom: 0 !important;
            padding-bottom: 0.5rem !important;
            padding-top: 0.5rem !important;
        }
        .main-content {
            padding-top: 0 !important;
        }
        #dashboardSection .row:first-child {
            margin-top: 0 !important;
        }
        #dashboardSection .row,
        #dashboardSection .card,
        #dashboardSection .col-12,
        #dashboardSection .col-md-3,
        #dashboardSection .col-md-6 {
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }
        #dashboardSection .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
            
        }
        #dashboardSection .card {
            margin-bottom: 0 !important;
        }
        #dashboardSection .row > [class^="col-"] {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }
        #dashboardSection .card.bg-gradient {
            margin-bottom: 0 !important;
        }
        #dashboardSection .row {
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }
        #dashboardSection .row + .row {
            margin-top: 0 !important;
        }
        #dashboardSection .col-12, #dashboardSection .col-md-3, #dashboardSection .col-md-6 {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }
        #dashboardSection .card.bg-gradient .card-body {
            padding-top: 0.2rem !important;
            padding-bottom: 0.2rem !important;
        }
        #dashboardSection .row,
        #dashboardSection .col-12,
        #dashboardSection .col-md-3,
        #dashboardSection .col-md-6,
        #dashboardSection .card,
        #dashboardSection .card-body {
            margin-top: 8px !important;
            margin-bottom: 60px !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }
        #dashboardSection .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        #dashboardSection .card.bg-gradient {
            margin-bottom: 0px !important;
        }
        #dashboardSection .row + .row {
            margin-top: 10px !important;
        }
        #dashboardSection .col-12, #dashboardSection .col-md-3, #dashboardSection .col-md-6 {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }
        #dashboardSection .card-body {
            min-height: unset !important;
        }
        #dashboardSection section {
            margin-bottom: 0.5rem;
        }
        #dashboard-bienvenue {
            margin-bottom: 0.8rem !important; /* ~4mm sur la plupart des écrans */
        }
        #dashboard-statistiques {
            margin-top: 0 !important;
        }
        #dashboard-bienvenue {
            margin-bottom: 50px !important;
            padding-bottom: 0 !important;
        }
     
        #dashboard-bienvenue .row,
        #dashboard-bienvenue .col-12,
        #dashboard-bienvenue .card,
        #dashboard-bienvenue .card-body {
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
        }
        #dashboard-statistiques {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }
        #dashboard-statistiques .row {
            margin-top: 0 !important;
            padding-top: 2cm !important;
        }
        #dashboard-derniers .col-12 {
            margin-top: 0 !important;
            padding-top: 1cm !important;
        }
        #dashboard-bienvenue + #dashboard-statistiques {
            margin-top: 0.4rem !important;
        }
        #dashboard-bienvenue section + section,
        #dashboard-bienvenue + section,
        #dashboard-bienvenue + #dashboard-statistiques {
            margin-top: 0.4rem !important;
        }
        #dashboard-bienvenue {
   
    height: 2cm;
    margin-top: 30px;
    margin-bottom: 20px;  /* ou essaie 1cm ou plus selon l'effet voulu */
}
#dashboard-statistiques {
            
    
              }
        
           
        #dashboard-derniers { border: 1px  ; margin-bottom: 50px;  height: 8cm }
        #dashboard-derniers .card-header {
            color: #222 !important;
        }
    </style>
</head>
<body>
<script>
    function showSection(section) {
        document.getElementById('dashboardSection').style.display = (section === 'dashboard') ? 'block' : 'none';
        document.getElementById('addUserSection').style.display = (section === 'addUser') ? 'block' : 'none';
        document.getElementById('inboxSection').style.display = (section === 'inbox') ? 'block' : 'none';
        document.getElementById('userListSection').style.display = (section === 'userList') ? 'block' : 'none';
        document.getElementById('commandeMaterielSection').style.display = (section === 'commandeMateriel') ? 'block' : 'none';
        document.getElementById('maintenanceMaterielSection').style.display = (section === 'maintenanceMateriel') ? 'block' : 'none';
        document.getElementById('affectationSection').style.display = (section === 'affectation') ? 'block' : 'none';
        document.getElementById('ticketsSection').style.display = (section === 'tickets') ? 'block' : 'none';
        // Sidebar active states
        document.getElementById('dashboardTab').classList.toggle('active', section === 'dashboard');
        document.getElementById('addUserTab').classList.toggle('active', section === 'addUser');
        document.getElementById('inboxTab').classList.toggle('active', section === 'inbox');
        document.getElementById('userListTab').classList.toggle('active', section === 'userList');
        document.getElementById('commandeMaterielTab').classList.toggle('active', section === 'commandeMateriel');
        document.getElementById('maintenanceMaterielTab').classList.toggle('active', section === 'maintenanceMateriel');
        document.getElementById('affectationTab').classList.toggle('active', section === 'affectation');
        document.getElementById('inboxTab').classList.toggle('active', section === 'tickets');
        document.getElementById('mainTitle').textContent =
            (section === 'dashboard') ? 'Accueil' :
            (section === 'addUser') ? 'Ajouter un utilisateur' :
            (section === 'inbox') ? 'Boîte de réception' :
            (section === 'tickets') ? 'Boîte de réception - Tickets' :
            (section === 'userList') ? 'Liste des utilisateurs' :
            (section === 'commandeMateriel') ? 'Commander un matériel' :
            (section === 'maintenanceMateriel') ? 'Envoyer en maintenance' :
            (section === 'affectation') ? 'Affectation' :
            '';
        // Met à jour le hash sans recharger ni scroller
        history.replaceState(null, null, '#' + section);
    }
    function toggleMaterielMenu() {
        var menu = document.getElementById('materielSubMenu');
        var chevron = document.getElementById('materielChevron');
        var isOpen = (menu.style.display === 'block');
        menu.style.display = isOpen ? 'none' : 'block';
        chevron.classList.toggle('fa-chevron-down', !isOpen);
        chevron.classList.toggle('fa-chevron-right', isOpen);
    }
    document.addEventListener('DOMContentLoaded', function() {
        // Cache toutes les sections d'abord
        document.getElementById('dashboardSection').style.display = 'none';
        document.getElementById('addUserSection').style.display = 'none';
        document.getElementById('inboxSection').style.display = 'none';
        document.getElementById('userListSection').style.display = 'none';
        document.getElementById('commandeMaterielSection').style.display = 'none';
        document.getElementById('maintenanceMaterielSection').style.display = 'none';
        document.getElementById('affectationSection').style.display = 'none';
        document.getElementById('ticketsSection').style.display = 'none';

        // Affiche la section selon le hash
        switch(window.location.hash) {
            case '#dashboard':
                showSection('dashboard');
                break;
            case '#commandeMateriel':
                showSection('commandeMateriel');
                break;
            case '#addUser':
                showSection('addUser');
                break;
            case '#inbox':
                showSection('inbox');
                break;
            case '#userList':
                showSection('userList');
                break;
            case '#maintenanceMateriel':
                showSection('maintenanceMateriel');
                break;
            case '#affectation':
                showSection('affectation');
                break;
            case '#tickets':
                showSection('tickets');
                break;
            default:
                showSection('dashboard'); // Par défaut, afficher le dashboard
        }
    });

    function filterMateriels() {
        var typeId = document.getElementById('type_id').value;
        var materielSelect = document.getElementById('materiel_id');
        var options = materielSelect.options;

        for (var i = 0; i < options.length; i++) {
            var opt = options[i];
            if (opt.value === "") {
                opt.style.display = "";
                continue;
            }
            if (opt.getAttribute('data-type') === typeId) {
                opt.style.display = "";
            } else {
                opt.style.display = "none";
            }
        }
        materielSelect.value = "";
    }

    function viewTicketDetail(ticketId) {
        // Charger les détails du ticket via AJAX
        fetch(`/admin/tickets/${ticketId}/detail`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Afficher les détails dans la modal
                    document.getElementById('ticketDetailContent').innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fa-solid fa-info-circle me-2"></i>Informations générales</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>ID du ticket :</strong></td>
                                        <td>#${data.ticket.Id}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Type :</strong></td>
                                        <td>${data.ticket.Type}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Statut :</strong></td>
                                        <td><span class="badge bg-${data.ticket.Statut == 'Ouvert' ? 'danger' : (data.ticket.Statut == 'Résolu' ? 'success' : 'primary')}">${data.ticket.Statut}</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Date d'ouverture :</strong></td>
                                        <td>${data.ticket.DateOuverture}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fa-solid fa-user me-2"></i>Informations utilisateur</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Nom :</strong></td>
                                        <td>${data.ticket.utilisateur ? data.ticket.utilisateur.Nom + ' ' + data.ticket.utilisateur.Prenom : 'Utilisateur inconnu'}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nom d'utilisateur :</strong></td>
                                        <td>${data.ticket.utilisateur ? data.ticket.utilisateur.UserName : 'N/A'}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6><i class="fa-solid fa-comment me-2"></i>Description du problème</h6>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <p class="mb-0">${data.ticket.Description}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6><i class="fa-solid fa-cog me-2"></i>Changer le statut</h6>
                                <select class="form-select" id="ticketStatusSelect">
                                    <option value="Ouvert" ${data.ticket.Statut == 'Ouvert' ? 'selected' : ''}>Ouvert</option>
                                    <option value="En cours" ${data.ticket.Statut == 'En cours' ? 'selected' : ''}>En cours</option>
                                    <option value="Résolu" ${data.ticket.Statut == 'Résolu' ? 'selected' : ''}>Résolu</option>
                                    <option value="Fermé" ${data.ticket.Statut == 'Fermé' ? 'selected' : ''}>Fermé</option>
                                </select>
                            </div>
                        </div>
                    `;
                    
                    // Stocker l'ID du ticket pour la mise à jour
                    document.getElementById('updateTicketStatus').setAttribute('data-ticket-id', ticketId);
                    
                    // Afficher la modal
                    new bootstrap.Modal(document.getElementById('ticketDetailModal')).show();
                } else {
                    alert('Erreur lors du chargement des détails du ticket');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors du chargement des détails du ticket');
            });
    }

    // Fonction pour mettre à jour le statut du ticket
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('updateTicketStatus').addEventListener('click', function() {
            const ticketId = this.getAttribute('data-ticket-id');
            const newStatus = document.getElementById('ticketStatusSelect').value;
            
            fetch(`/admin/tickets/${ticketId}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    statut: newStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Statut mis à jour avec succès !');
                    // Fermer la modal
                    bootstrap.Modal.getInstance(document.getElementById('ticketDetailModal')).hide();
                    // Recharger la page pour mettre à jour l'affichage
                    location.reload();
                } else {
                    alert('Erreur lors de la mise à jour du statut');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors de la mise à jour du statut');
            });
        });
    });
</script>
    <div class="container-fluid">
        <div class="row" style="height: 100vh; min-height: 100vh;">
            <nav class="col-md-2 d-none d-md-block sidebar p-0">
                <div class="logo">
                    <img src="{{ asset('maroc.png') }}" alt="Logo PMP" style="height: 70px; margin-right: 12px;">
                </div>
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" id="dashboardTab" href="#dashboard" onclick="showSection('dashboard'); return false;">
                                <i class="fa-solid fa-house"></i> Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" id="addUserTab" href="#addUser" onclick="showSection('addUser'); return false;">
                                <i class="fa-solid fa-user-plus"></i> Ajouter un utilisateur
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="inboxTab" href="#tickets" onclick="showSection('tickets'); return false;">
                                <i class="fa-solid fa-ticket"></i> Boîte de réception
                                @php
                                    $ticketsCount = \App\Models\TicketsUtilisateur::where('Statut', 'Ouvert')->count();
                                @endphp
                                @if($ticketsCount > 0 && !session('tickets_seen'))
                                    <span class="badge bg-danger ms-2">{{ $ticketsCount }}</span>
                                @endif
                            </a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link" id="userListTab" href="#userList" onclick="showSection('userList')">
                                <i class="fa-solid fa-users"></i> Liste des utilisateurs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="materielTab" href="#" onclick="toggleMaterielMenu()">
                                <i class="fa-solid fa-box"></i> Matériel
                                <i class="fa-solid fa-chevron-right float-end" id="materielChevron"></i>
                            </a>
                            <ul class="nav flex-column ms-3" id="materielSubMenu" style="display:none;">
                                <li class="nav-item">
                                    <a class="nav-link" id="commandeMaterielTab" href="#commandeMateriel" onclick="showSection('commandeMateriel')">
                                        <i class="fa-solid fa-cart-plus"></i> Commander un matériel
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="maintenanceMaterielTab" href="#maintenanceMateriel" onclick="showSection('maintenanceMateriel')">
                                        <i class="fa-solid fa-screwdriver-wrench"></i> Envoyer en maintenance
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="affectationTab" href="#affectation" onclick="showSection('affectation'); return false;">
                                <i class="fa-solid fa-share-nodes"></i> Affectation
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
            <main class="col-md-10 ms-sm-auto px-0 main-content-area">
                <div class="main-header">
                    <h2 id="mainTitle" ">Ajouter un utilisateur</h2>
                    <div>
                        <i class="fa-solid fa-user-shield fa-lg" style="color:#005baa;"></i>
                    </div>
                </div>
                <div class="main-content" >
                    <div id="dashboardSection" style="display:none;">
                        <!-- Section Bienvenue -->
                        <section id="dashboard-bienvenue">
                            <div class="row g-0 m-0">
                                <div class="col-12 p-0">
                                    <div class="card bg-gradient shadow border-0" style="background: linear-gradient(90deg, #005baa 0%, #f9b233 100%); color: #fff;">
                                        <div class="card-body d-flex justify-content-between align-items-start">
                                            <div>
                                                <h2 class="mb-1">Bienvenue 👋</h2>
                                                <p class="mb-0 fs-5">
                                                    Heureux de vous revoir,
                                                    <b>
                                                        {{ Auth::user() ? Auth::user()->UserName : 'Administrateur' }}
                                                    </b> !
                                                </p>
                                            </div>
                                            <i class="fa-solid fa-gauge-high fa-3x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Section Statistiques -->
                        <section id="dashboard-statistiques"   >
                            <div class="row g-0 m-0" >
                                <div class="col-md-3 col-6"style=" border-radius: 10px; height: 150px;">
                                    <div class="card text-center shadow border-0 h-100 mb-0 mt-0">
                                        <div class="card-body text-dark" >
                                            <i class="fa-solid fa-users fa-2x mb-2 text-primary"></i>
                                            <h6 class="card-title mb-0">Utilisateurs</h6>
                                            <h2 class="fw-bold counter" data-target="{{ count($utilisateurs ?? []) }}">0</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6" style="margin-top: 20px; border-radius: 10px; height: 150px;">
                                    <div class="card text-center shadow border-0 h-100 mb-0 mt-0">
                                        <div class="card-body">
                                            <i class="fa-solid fa-boxes-stacked fa-2x mb-2 text-success"></i>
                                            <h6 class="card-title mb-0">Matériels</h6>
                                            <h2 class="fw-bold counter" data-target="{{ count($materiels ?? []) }}">0</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6" style="margin-top: 20px; border-radius: 10px; height: 150px;">
                                    <div class="card text-center shadow border-0 h-100 mb-0 mt-0">
                                        <div class="card-body">
                                            <i class="fa-solid fa-screwdriver-wrench fa-2x mb-2 text-warning"></i>
                                            <h6 class="card-title mb-0">Maintenances</h6>
                                            <h2 class="fw-bold counter" data-target="{{ count($maintenances ?? []) }}">0</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6" style="margin-top: 20px; border-radius: 10px; height: 150px;">
                                    <div class="card text-center shadow border-0 h-100 mb-0 mt-0">
                                        <div class="card-body">
                                            <i class="fa-solid fa-cart-shopping fa-2x mb-2 text-danger"></i>
                                            <h6 class="card-title mb-0">Commandes</h6>
                                            <h2 class="fw-bold counter" data-target="{{ count($commandes ?? []) }}">0</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Section Derniers utilisateurs et maintenances (remontée en haut) -->
                        <section id="dashboard-derniers" style="margin-top: -10cm;">
                            <div class="row g-4 m-0" >
                                <div class="col-md-6" >
                                    <div class="card shadow border-0">
                                        <div class="card-header bg-light text-dark">
                                            <i class="fa-solid fa-users"></i> Derniers utilisateurs
                                        </div>
                                        <ul class="list-group list-group-flush text-dark">
                                            @foreach($utilisateurs->reverse()->take(5) as $user)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    {{ $user->Nom }} {{ $user->Prenom }}
                                                    <span class="badge bg-primary">{{ $user->role->Libelle ?? '' }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6 "  >
                                    <div class="card shadow border-0">
                                        <div class="card-header bg-light text-dark">
                                            <i class="fa-solid fa-screwdriver-wrench"></i> Dernières maintenances
                                        </div>
                                        <ul class="list-group list-group-flush text-dark">
                                            @foreach(($maintenances ?? collect())->sortByDesc('DateMaintenance')->take(5) as $mnt)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    {{ $mnt->DateMaintenance }} 
                                                    <span class="badge bg-warning text-dark">{{ $mnt->source->Nom ?? '' }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- BOUTONS D'ACTION -->
                        <div class="row g-4 m-0 mt-2 mb-4" style="margin-top: 18px;">
                            <div class="col-12 text-center">
                                <a href="#addUser" onclick="showSection('addUser'); return false;" 
                                   class="btn btn-primary m-2 py-2 px-4" 
                                   style="font-size: 1.1rem; font-weight: 500; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                                    <i class="fa-solid fa-user-plus me-2"></i> Ajouter un utilisateur
                                </a>
                                <a href="#commandeMateriel" onclick="showSection('commandeMateriel'); return false;" 
                                   class="btn btn-success m-2 py-2 px-4" 
                                   style="font-size: 1.1rem; font-weight: 500; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                                    <i class="fa-solid fa-cart-plus me-2"></i> Commander un matériel
                                </a>
                                <a href="#maintenanceMateriel" onclick="showSection('maintenanceMateriel'); return false;" 
                                   class="btn btn-warning m-2 py-2 px-4" 
                                   style="font-size: 1.1rem; font-weight: 500; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                                    <i class="fa-solid fa-screwdriver-wrench me-2"></i> Envoyer en maintenance
                                </a>
                            </div>
                        </div>
                    </div>
                    <div id="addUserSection" style="display:none;">
                        <div class="styled-form mt-3 mb-4">
                            <h4 class="mb-4" style="color:#002147;font-weight:600;">
                                <i class="fa-solid fa-user-plus me-2"></i>Ajouter un utilisateur
                            </h4>
                            <!-- Place le message ici -->
                            @if (session('success_add_user'))
                                <div class="alert alert-success" id="success-alert">
                                    {{ session('success_add_user') }}
                                </div>
                                <script>
                                    setTimeout(function() {
                                        document.getElementById('success-alert').style.display = 'none';
                                    }, 4000);
                                    // Supprimer le message de l'historique du navigateur pour éviter qu'il réapparaisse après un refresh
                                    if (window.history.replaceState) {
                                        window.history.replaceState(null, null, window.location.href);
                                    }
                                </script>
                            @endif

                            <form method="POST" action="{{ url('/adminhome/add-user') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="nom" class="form-label">Nom</label>
                                    <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                                    <input type="text" class="form-control" id="nom" name="nom" required>
                                </div>
                                <div class="form-group">
                                    <label for="prenom" class="form-label">Prénom</label>
                                    <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                                    <input type="text" class="form-control" id="prenom" name="prenom" required>
                                </div>
                                <div class="form-group">
                                    <label for="grade" class="form-label">Grade</label>
                                    <span class="input-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                                    <select class="form-select" id="grade" name="grade">
                                        <option value="">Sélectionner un grade</option>
                                        @foreach($grades as $grade)
                                            <option value="{{ $grade->Id }}">{{ $grade->Libelle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="bureau" class="form-label">Bureau</label>
                                    <span class="input-icon"><i class="fa-solid fa-building"></i></span>
                                    <select class="form-select" id="bureau" name="bureau">
                                        <option value="">Sélectionner un bureau</option>
                                        @foreach($bureaux as $bureau)
                                            <option value="{{ $bureau->Id }}">{{ $bureau->Num }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="filiere" class="form-label">Filière</label>
                                    <span class="input-icon"><i class="fa-solid fa-layer-group"></i></span>
                                    <select class="form-select" id="filiere" name="filiere">
                                        <option value="">Sélectionner une filière</option>
                                        @foreach($filieres as $filiere)
                                            <option value="{{ $filiere->Id }}">{{ $filiere->Libelle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="fonction" class="form-label">Fonction</label>
                                    <span class="input-icon"><i class="fa-solid fa-briefcase"></i></span>
                                    <select class="form-select" id="fonction" name="fonction">
                                        <option value="">Sélectionner une fonction</option>
                                        @foreach($fonctions as $fonction)
                                            <option value="{{ $fonction->Id }}">{{ $fonction->Libelle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="role" class="form-label">Rôle</label>
                                    <span class="input-icon"><i class="fa-solid fa-user-tag"></i></span>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="">Sélectionner un rôle</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->Id }}">{{ $role->Libelle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="username" class="form-label">Nom d'utilisateur</label>
                                    <span class="input-icon"><i class="fa-solid fa-user-circle"></i></span>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="form-group">
                                    <label for="password" class="form-label">Mot de passe</label>
                                    <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Ajouter</button>
                            </form>
                        </div>
                    </div>
                    <div id="inboxSection" style="display:none;">
                        <div class="card shadow mb-4">
                            <div class="card-header">Boîte de réception</div>
                            <div class="card-body">
                                <p>La boîte de réception sera affichée ici.</p>
                            </div>
                        </div>
                    </div>
                    <div id="userListSection" style="display:none;">
                        <div class="card shadow mb-4">
                            <div class="card-header">Liste des utilisateurs</div>
                            <div class="card-body">
                                <!-- Place le message ici -->
                                @if (session('success_edit_user'))
                                    <div class="alert alert-success" id="success-alert">
                                        {{ session('success_edit_user') }}
                                    </div>
                                    <script>
                                        setTimeout(function() {
                                            document.getElementById('success-alert').style.display = 'none';
                                        }, 4000);
                                        if (window.history.replaceState) {
                                            window.history.replaceState(null, null, window.location.href);
                                        }
                                    </script>
                                @endif
                                @if (session('success_delete_user'))
                                    <div class="alert alert-success" id="success-alert">
                                        {{ session('success_delete_user') }}
                                    </div>
                                    <script>
                                        setTimeout(function() {
                                            document.getElementById('success-alert').style.display = 'none';
                                        }, 4000);
                                        if (window.history.replaceState) {
                                            window.history.replaceState(null, null, window.location.href);
                                        }
                                    </script>
                                @endif

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead style="background:#f5f6fa;">
                                            <tr>
                                                <th>Nom</th>
                                                <th>Prénom</th>
                                                <th>Nom d'utilisateur</th>
                                                <th>Rôle</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($utilisateurs as $user)
                                                <tr>
                                                    <td>{{ $user->Nom }}</td>
                                                    <td>{{ $user->Prenom }}</td>
                                                    <td>{{ $user->UserName }}</td>
                                                    <td>{{ $user->role->Libelle ?? '' }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.user.edit', $user->Id) }}" class="btn btn-sm btn-outline-primary me-2">
                                                            <i class="fa-solid fa-pen"></i> Modifier
                                                        </a>
                                                        <form action="{{ route('admin.user.delete', $user->Id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cet utilisateur ?')">
                                                                <i class="fa-solid fa-trash"></i> Supprimer
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="commandeMaterielSection" style="display:none;">
                        <div class="card shadow mb-4">
                            <div class="card-header">Commander un matériel</div>
                            <div class="card-body">
                                @if ($msg = session()->pull('success'))
                                    <div class="alert alert-success" id="success-alert">
                                        {{ $msg }}
                                    </div>
                                    <script>
                                        // Masquer le message après 4 secondes
                                        setTimeout(function() {
                                            document.getElementById('success-alert').style.display = 'none';
                                        }, 4000);

                                        // Supprimer le message de l'historique du navigateur pour éviter qu'il réapparaisse après un refresh
                                        if (window.history.replaceState) {
                                            window.history.replaceState(null, null, window.location.href);
                                        }
                                    </script>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('commande.store') }}">
                                    @csrf
                                    <label>Fournisseur</label>
                                    <select name="source_id" required>
                                        @foreach($sources as $source)
                                            <option value="{{ $source->Id }}">{{ $source->Nom }}</option>
                                        @endforeach
                                    </select>
                                    <label>Type de matériel</label>
                                    <select name="type_materiel_id" required>
                                        @foreach($types as $type)
                                            <option value="{{ $type->Id }}">{{ $type->Nom }}</option>
                                        @endforeach
                                    </select>
                                    <label>Nom du matériel</label>
                                    <input type="text" name="nom_materiel" required>
                                    <label>Quantité</label>
                                    <input type="number" name="quantite" min="1" required>
                                    <label>Date de commande</label>
                                    <input type="date" name="date" required>
                                    <button type="submit">Commander</button>
                                </form>
                            </div>
                        </div>
                        <hr>
                        <h5>Liste des commandes</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Fournisseur</th>
                                    <th>Date</th>
                                    <th>Matériel</th>
                                    <th>Type</th>
                                    <th>Quantité</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commandes as $commande)
                                    @foreach($commande->lignesCommandes as $ligne)
                                        <tr>
                                            <td>{{ $commande->Id }}</td>
                                            <td>{{ $commande->source->Nom ?? '' }}</td>
                                            <td>{{ $commande->Date }}</td>
                                            <td>{{ $ligne->materiel->Nom ?? '' }}</td>
                                            <td>{{ $ligne->materiel->typeMateriel->Nom ?? '' }}</td>
                                            <td>{{ $ligne->Quantite }}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div id="maintenanceMaterielSection" style="display:none;">
                        <div class="card shadow mb-4">
                            <div class="card-header">Envoyer un matériel en maintenance</div>
                            <div class="card-body">
                                @if (session('success_maintenance'))
                                    <div class="alert alert-success" id="success-alert">
                                        {{ session('success_maintenance') }}
                                    </div>
                                    <script>
                                        setTimeout(function() {
                                            document.getElementById('success-alert').style.display = 'none';
                                        }, 4000);

                                        // Supprimer le message de l'historique du navigateur pour éviter qu'il réapparaisse après un refresh
                                        if (window.history.replaceState) {
                                            window.history.replaceState(null, null, window.location.href);
                                        }
                                    </script>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('maintenance.store') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="materiel_id" class="form-label">Matériel</label>
                                        <select class="form-select" id="materiel_id" name="materiel_id" required>
                                            <option value="">Sélectionner un matériel</option>
                                            @foreach($materiels as $materiel)
                                                <option value="{{ $materiel->Id }}">
                                                    {{ $materiel->Nom }} ({{ $materiel->typeMateriel->Nom ?? '' }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="source_id" class="form-label">Fournisseur (pour maintenance)</label>
                                        <select class="form-select" id="source_id" name="source_id" required>
                                            <option value="">Sélectionner un fournisseur</option>
                                            @foreach($sources as $source)
                                                <option value="{{ $source->Id }}">{{ $source->Nom }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="date" class="form-label">Date d'envoi en maintenance</label>
                                        <input type="date" class="form-control" id="date" name="date" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Envoyer en maintenance</button>
                                </form>
                            </div>
                        </div>
                        <hr>
                        <h5>Liste des maintenances</h5>

                        <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                    <th>#</th>
                                    <th>Fournisseur</th>
                                    <th>Date</th>
                                    <th>Matériel</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                @foreach($maintenances as $maintenance)
                                    @foreach($maintenance->lignesMaintenance as $ligne)
                                        <tr>
                                            <td>{{ $maintenance->id }}</td>
                                            <td>{{ $maintenance->source->Nom ?? '' }}</td>
                                            <td>{{ $maintenance->DateMaintenance }}</td>
                                            <td>{{ $ligne->materiel->Nom ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                    </tbody>
                                </table>
                    </div>
                    
                    <!-- Section Boîte de réception des tickets -->
                    <div id="ticketsSection" style="display:none;">
                        <div class="card shadow mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-ticket me-2"></i>
                                    Boîte de réception - Tickets
                                </h5>
                            </div>
                            <div class="card-body">
                                @if(isset($tickets) && $tickets->count() > 0)
                                    <div class="row">
                                        @foreach($tickets as $ticket)
                                            <div class="col-12 mb-3">
                                                <div class="card border-left-{{ $ticket->Statut == 'Ouvert' ? 'danger' : ($ticket->Statut == 'Résolu' ? 'success' : 'primary') }}">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div class="flex-grow-1">
                                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                                    <h6 class="card-title mb-0">
                                                                        <i class="fa-solid fa-ticket me-2"></i>
                                                                        Ticket #{{ $ticket->Id }} - {{ $ticket->Type }}
                                                                    </h6>
                                                                    <span class="badge bg-{{ $ticket->Statut == 'Ouvert' ? 'danger' : ($ticket->Statut == 'Résolu' ? 'success' : 'primary') }}">
                                                                        {{ $ticket->Statut }}
                                                                    </span>
                                                                </div>
                                                                <p class="card-text">
                                                                    <strong>Utilisateur :</strong> 
                                                                    {{ $ticket->utilisateur ? $ticket->utilisateur->Nom . ' ' . $ticket->utilisateur->Prenom : 'Utilisateur inconnu' }}
                                                                </p>
                                                                <p class="card-text">
                                                                    <strong>Description :</strong> {{ $ticket->Description }}
                                                                </p>
                                                                <small class="text-muted">
                                                                    <i class="fa-solid fa-clock me-1"></i>
                                                                    {{ \Carbon\Carbon::parse($ticket->DateOuverture)->format('d/m/Y H:i') }}
                                                                </small>
                                                            </div>
                                                            <div class="ms-3">
                                                                <button class="btn btn-outline-primary btn-sm" onclick="viewTicketDetail({{ $ticket->Id }})">
                                                                    <i class="fa-solid fa-eye"></i> Voir
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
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
                    
                    <div id="affectationSection" style="display:none;">
                        <div class="card shadow mb-4">
                            <div class="card-header">Affecter un ou plusieurs matériels à un utilisateur</div>
                            <div class="card-body">
                                @if (session('success_affectation'))
                                    <div class="alert alert-success" id="success-affectation-alert">
                                        {{ session('success_affectation') }}
                                    </div>
                                    <script>
                                        setTimeout(function() {
                                            var alert = document.getElementById('success-affectation-alert');
                                            if(alert) alert.style.display = 'none';
                                        }, 4000);
                                    </script>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('affectation.store') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="utilisateur_id" class="form-label">Utilisateur</label>
                                        <select class="form-select" id="utilisateur_id" name="utilisateur_id" required>
                                            <option value="">Sélectionner un utilisateur</option>
                                            @foreach($utilisateurs as $user)
                                                <option value="{{ $user->Id }}">{{ $user->Nom }} {{ $user->Prenom }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="materiel_ids" class="form-label">Matériels à affecter</label>
                                        <select class="form-select" id="materiel_ids" name="materiel_ids[]" multiple required>
                                            @foreach($materiels as $materiel)
                                                <option value="{{ $materiel->Id }}">
                                                    {{ $materiel->Nom }} ({{ $materiel->typeMateriel->Nom ?? '' }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="form-text text-muted">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs matériels.</small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_affectation" class="form-label">Date d'affectation</label>
                                        <input type="date" class="form-control" id="date_affectation" name="date_affectation" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_retour" class="form-label">Date de retour</label>
                                        <input type="date" class="form-control" id="date_retour" name="date_retour">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Affecter</button>
                                </form>
                            </div>
                        </div>
                        @if(isset($affectations) && count($affectations))
                            <div class="mt-4">
                                <h5>Dernières affectations</h5>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Utilisateur</th>
                                            <th>Bureau</th>
                                            <th>Matériel</th>
                                            <th>Date d'affectation</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($affectations as $aff)
                                            <tr>
                                                <td>{{ $aff->utilisateur->Nom ?? '' }} {{ $aff->utilisateur->Prenom ?? '' }}</td>
                                                <td>{{ $aff->utilisateur->bureau->Num ?? '' }}</td>
                                                <td>{{ $aff->materiel->Nom ?? '' }}</td>
                                                <td>{{ $aff->DateAffectation }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal pour afficher les détails du ticket -->
    <div class="modal fade" id="ticketDetailModal" tabindex="-1" aria-labelledby="ticketDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ticketDetailModalLabel">
                        <i class="fa-solid fa-ticket me-2"></i>
                        Détails du ticket
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="ticketDetailContent">
                    <!-- Le contenu sera chargé dynamiquement -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" id="updateTicketStatus">Mettre à jour le statut</button>
                </div>
            </div>
        </div>
    </div>
    <script>
document.querySelectorAll('.counter').forEach(counter => {
    const updateCount = () => {
        const target = +counter.getAttribute('data-target');
        const count = +counter.innerText;
        const increment = Math.ceil(target / 30);
        if(count < target) {
            counter.innerText = count + increment;
            setTimeout(updateCount, 20);
        } else {
            counter.innerText = target;
        }
    };
    updateCount();
});
</script>
</body>
</html>