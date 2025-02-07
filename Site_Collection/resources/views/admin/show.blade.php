@extends('template')

@section('title', 'Affichage d\'un utilisateur')

@section('content')
    <div class="user-details">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Détails de l'utilisateur</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h5>Nom :</h5>
                    <p>{{ $admin->name }}</p>
                </div>

                <div class="mb-3">
                    <h5>Email :</h5>
                    <p>{{ $admin->email }}</p>
                </div>
                <div class="mb-3">
                    <h5>Rôle :</h5>
                    <p>
                        @if ($admin->getRoleNames()->isNotEmpty())
                            <span class="badge bg-success" style="text-transform: uppercase;">{{ $admin->getRoleNames()->join(', ') }}</span>
                        @else
                            <span class="badge bg-secondary">Aucun rôle</span>
                        @endif
                    </p>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ url('/admin') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>
    </div>
@endsection
