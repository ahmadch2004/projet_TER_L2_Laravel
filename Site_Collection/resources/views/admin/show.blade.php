@extends('template')

@section('title', 'Affichage d\'un utilisateur')

@section('content')
    <div class="user-details">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Détails de l'utilisateur</h4>
            </div>
            <div class="card-body">
			
				<!-- Nom -->
                <div class="mb-3">
                    <h5>Nom :</h5>
                    <p>{{ $admin->name }}</p>
                </div>
				
				<!-- Prénom -->
				@if (!empty($admin->f_name)) 
                    <div class="mb-3">
                        <h5>Prénom :</h5>
                        <p>{{ $admin->f_name }}</p>
                    </div>
                @endif

				<!-- Email -->
                <div class="mb-3">
                    <h5>Email :</h5>
                    <p>{{ $admin->email }}</p>
                </div>
				
				<!-- date de naissance -->
				@if (!empty($admin->b_date)) 
                    <div class="mb-3">
                        <h5>Date de naissance :</h5>
                        <p>{{ \Carbon\Carbon::parse($admin->b_date)->format('d/m/Y') }}</p>
                    </div>
                @endif
				
				<!-- numéro de téléphone -->
				@if (!empty($admin->ph_number)) 
                    <div class="mb-3">
                        <h5>numéro de téléphone :</h5>
                        <p>{{ $admin->getFormattedPhoneNumber() }}</p>
                    </div>
                @endif
				
				<!-- adresse -->
				@if (!empty($admin->address)) 
                    <div class="mb-3">
                        <h5>adresse :</h5>
                        <p>{{ $admin->address }}</p>
                    </div>
                @endif
				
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
				
				<!-- indice de confiance -->
				@if (!empty($admin->ind_conf)) 
                    <div class="mb-3">
                        <h5>indice de confiance :</h5>
                        <p>{{ $admin->ind_conf }}</p>
                    </div>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ url('/admin') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>
    </div>
@endsection
