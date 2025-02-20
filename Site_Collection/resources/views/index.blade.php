@extends('template')

@section('title', auth()->user() && auth()->user()->hasRole('admin') ? 'Espace Administrateur - CollectionMania' : 'Espace Collectionneur - CollectionMania')

@section('content')
    @if(auth()->user() && auth()->user()->hasRole('admin'))
        {{-- Page Administrateur --}}
        <section class="hero">
            <div class="container">
                <h1>Bienvenue sur l'espace Administrateur</h1>
                <p>Gérez les utilisateurs, surveillez les activités et assurez le bon fonctionnement de la plateforme.</p>
                @can('edit user')
                    <div class="container d-flex justify-content-center">
                        <div class="cta-buttons">
                            <a href="{{ route('admin.index') }}" class="btn btn-primary">
                                <i class="fas fa-users"></i> Gestion des Utilisateurs
                            </a>
                        </div>
                    </div>
                @endcan
            </div>
        </section>
        <section class="features">
            <div class="container">
                <h2>Outils Administrateurs</h2>
                <p>Accédez aux outils de gestion des comptes, aux paramètres de modération et aux statistiques de la plateforme.</p>
            </div>
        </section>
    @else
        {{-- Page Collectionneur --}}
        <section class="hero">
            <div class="container">
                <h1>Bienvenue sur l'espace Collectionneur</h1>
                <p>Explorez votre collection, ajoutez de nouveaux objets et partagez vos trouvailles avec la communauté.</p>
            </div>
        </section>
        <section class="features">
            <div class="container">
                <h2>Outils Collectionneur</h2>
                <p>Gérez votre collection, consultez les dernières nouveautés et échangez avec d'autres passionnés.</p>
            </div>
        </section>
    @endif
@endsection
