@extends('template')

@section('title', "Objets de : " . $collection->nom_collection)

@section('content')
    <h1>Titre de la collection : {{ $collection->nom_collection }}</h1>

    <a href="{{ route('collection.index') }}" class="btn btn-secondary mb-3">Retour aux collections</a>
    <a href="{{ route('collection.objet.create', ['collection' => $collection->id]) }}" class="btn btn-success">
        Ajouter un Objet
    </a>

    <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px;">
        @foreach($objetList as $objet)
            <div style="text-align: center; width: 150px;">
            @if($objet->collection->is_private && !auth()->check())
                <img src="{{ asset('images/locked-image.jpg') }}" alt="Image privée">
            @else
                <img src="{{ asset('storage/' . $objet->image) }}" alt="{{ $objet->nom_objet }}">
            @endif
                <p>{{ $objet->nom_objet }}</p>
            </div>
        @endforeach
    </div>
@endsection
