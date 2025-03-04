@extends('template')

@section('title', "Objets de : " . $collection->nom_collection)

@section('content')
    <h1 class="collection-title">Titre de la collection : {{ $collection->nom_collection }}</h1>

    <div class="objet-container">
        @foreach($objetList as $objet)
            <div class="polaroid">
                <img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}" alt="{{ $objet->nom_objet }}" class="objet-image">
                <div class="polaroid-caption">
                    <p>{{ $objet->nom_objet }}</p>
                    <p class="objet-description">{{ $objet->description_objet }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="collection-actions">
        <a href="{{ route('collection.index') }}" class="btn btn-secondary">Retour aux collections</a>
        <a href="{{ route('collection.objet.create', ['collection' => $collection->id]) }}" class="btn btn-success">
            Ajouter un Objet
        </a>
    </div>
@endsection
