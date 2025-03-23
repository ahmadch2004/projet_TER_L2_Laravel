@extends('template')

@section('title', auth()->user()?->hasRole('admin') ? 'Espace Administrateur - CollectionMania'
                : (auth()->user()?->hasRole('expert') ? 'Espace Expert - CollectionMania'
                : 'Espace Collectionneur - CollectionMania'))

@section('content')
    <section class="hero">
        <div class="container">
            {{-- 🔹 Titre dynamique selon le rôle --}}
            @if(auth()->user()?->hasRole('admin'))
                <h1>Bienvenue sur l'espace Administrateur</h1>
                <p>Gérez les utilisateurs, surveillez les activités et accédez à vos collections.</p>

                <div class="container d-flex justify-content-center mb-2">
                    <div class="cta-buttons">
                        <a href="{{ route('admin.index') }}" class="btn btn-primary">
                            <i class="fas fa-users"></i> Gestion des Utilisateurs
                        </a>
                        <a href="{{ route('collection.index') }}" class="btn btn-primary">
                            <i class="fas fa-box"></i> Mes Collections
                        </a>
                    </div>
                </div>

            @elseif(auth()->user()?->hasRole('expert'))
                <h1>Bienvenue sur l'espace Expert</h1>
                <p>Consultez les collections publiques et validez les objets proposés.</p>

                <div class="container d-flex justify-content-center">
                    <div class="cta-buttons">
                        <a href="{{ route('collection.index', ['filter' => 'public']) }}" class="btn btn-primary">
                            <i class="fas fa-check-circle"></i> Valider des Objets
                        </a>
                    </div>
                </div>

            @else
                <h1>Bienvenue sur votre espace Collectionneur</h1>
                <p>Créez, gérez vos collections et échangez avec d'autres utilisateurs.</p>

                <div class="container d-flex justify-content-center">
                    <div class="cta-buttons">
                        <a href="{{ route('collection.index') }}" class="btn btn-primary">
                            <i class="fas fa-box"></i> Mes Collections
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="features mt-4">
        <div class="container">
            <h2>Fonctionnalités disponibles</h2>
            <p>Accédez aux outils correspondant à votre rôle sur la plateforme.</p>
        </div>
    </section>
@endsection
