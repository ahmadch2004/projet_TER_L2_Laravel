@extends('template')

@section('title', auth()->user()?->hasRole('admin') ? 'Espace Administrateur - CollectionMania'
                : (auth()->user()?->hasRole('expert') ? 'Espace Expert - CollectionMania'
                : 'Espace Collectionneur - CollectionMania'))

@section('content')

<main class="error-container">
    <div class="error-content">
        <h1>Oups ! Une erreur est survenue.</h1>
        <p>Il semble que quelque chose ne se soit pas bien passé. Mais Winter is coming comme on dit dans le milieu ❄️</p>

        <a href="{{ url('/') }}" class="btn btn-primary">
            <i class="fas fa-home"></i> Retourner à l'accueil
        </a>
    </div>
</main>
@endsection
