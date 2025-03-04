@extends('template')

@section('title', 'Affichage d\'un objet')

@section('content')
    <div class="user-details">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Détails de l'objet</h4>
            </div>
            <div class="card-body">

			    <!-- Statut Authentification -->
                <div class="mb-3">
                    <h5> @if($objet->statut_auth == 1)
                            Authentifié
                        @else
                            Non authentifié
                        @endif </h5>
                </div>

                <!-- Nom -->
                <div class="mb-3">
                    <h5>Nom :</h5>
                    <p>{{ $objet->nom_objet }}</p>
                </div>

				<!-- Description -->
                    <div class="mb-3">
                        <h5>Description :</h5>
                        <p>{{ $objet->description_objet }}</p>
                    </div>

				<!-- Image -->
                <div class="mb-3">
                    <h5>Image :</h5>
                    <p><img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}" alt="{{ $objet->nom_objet }}"></p>
                </div>

				
            </div>
            <div class="card-footer">
                <a href="{{ route('collection.objet.index', $collection->id) }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>
    </div>
@endsection
