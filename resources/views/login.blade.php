<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - PMP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background: #002147;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        }
        .login-container {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            padding: 2.5rem 2rem 2rem 2rem;
            max-width: 400px;
            width: 100%;
        }
        .login-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .login-logo span {
            color: #f9b233;
            font-size: 2rem;
            font-weight: bold;
            letter-spacing: 2px;
            margin-left: 10px;
        }
        .form-label {
            color: #005baa;
            font-weight: 500;
        }
        .input-icon {
            position: absolute;
            left: 16px;
            top: 0;
            height: 100%;
            display: flex;
            align-items: center;
            color: #005baa;
            font-size: 1.1rem;
            pointer-events: none;
        }
        .form-control {
            padding-left: 2.2rem;
            border-radius: 8px;
            border: 1.5px solid #dbe2ef;
            background: #f5f6fa;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: #005baa;
            box-shadow: 0 0 0 2px #f9b23333;
            background: #fff;
        }
        .btn-primary {
            background: #f9b233;
            color: #002147;
            border: none;
            font-weight: 600;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s;
            width: 100%;
            padding: 0.7rem 0;
            font-size: 1.1rem;
            letter-spacing: 1px;
            margin-top: 0.5rem;
        }
        .btn-primary:hover {
            background: #002147;
            color: #f9b233;
        }
        .alert-danger {
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-logo">
            <img src="{{ asset('maroc.png') }}" alt="Logo PMP" style="height: 70px; margin-right: 12px;">
            
        </div>
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="mb-3 position-relative">
                <label for="username" class="form-label">Nom d'utilisateur</label>
                <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                <input type="text" class="form-control" id="username" name="username" required autofocus>
            </div>
            <div class="mb-3 position-relative">
                <label for="password" class="form-label">Mot de passe</label>
                <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-right-to-bracket me-2"></i>Se connecter</button>
        </form>
    </div>
</body>
</html>