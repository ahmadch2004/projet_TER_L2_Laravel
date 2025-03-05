@extends('template')

@section('title', auth()->user() && auth()->user()->hasRole('admin') ? 'Espace Administrateur - CollectionMania' : 'Espace Collectionneur - CollectionMania')

@section('content')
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
                @can('valid objet')
                    <div class="container d-flex justify-content-center">
                        <div class="cta-buttons">
                            <a href="{{ route('collection.index', ['filter' => 'public']) }}" class="btn btn-primary">
                                <i class="fas fa-users"></i> Expertise des Collections 
                            </a>
                        </div>
                    </div>
                @endcan
                @if(!auth()->user()->hasRole('expert'))
                <div class="container d-flex justify-content-center">
                    <div class="cta-buttons">
                        <a href="{{ route('collection.index') }}" class="btn btn-primary">
                            <i class="fas fa-users"></i> Gestion des Collections
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </section>
        <section class="features">
            <div class="container">
                <h2>Outils Administrateurs</h2>
                <p>Accédez aux outils de gestion des comptes, aux paramètres de modération et aux statistiques de la plateforme.</p>
            </div>
        </section>

@endsection
