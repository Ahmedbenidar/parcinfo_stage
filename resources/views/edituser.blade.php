@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">Modifier l'utilisateur</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.user.update', $user->Id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="{{ $user->Nom }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" value="{{ $user->Prenom }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control" id="username" name="username" value="{{ $user->UserName }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="role_id" class="form-label">Rôle</label>
                            <select class="form-select" id="role_id" name="role_id">
                                @foreach(\App\Models\Role::all() as $role)
                                    <option value="{{ $role->Id }}" {{ $user->RoleId == $role->Id ? 'selected' : '' }}>
                                        {{ $role->Libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                        <a href="{{ route('admin.home') }}" class="btn btn-secondary ms-2">Annuler</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 