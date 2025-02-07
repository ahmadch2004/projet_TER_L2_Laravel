@extends('template')

@section('title', 'Bienvenue sur l\'accueil')

@section('content')
    <section class="hero">
        <div class="container">
            <h1>Bienvenue sur la page d'accueil</h1>
            <p>Ceci est une page index simple.</p>
            <a href="{{ route('admin.index') }}" class="btn btn-primary">
                <i class="fas fa-users"></i> Aller à la page des Utilisateurs
            </a>
            <div class="cta-buttons">
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
