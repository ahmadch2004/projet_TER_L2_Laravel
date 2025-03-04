@extends('template')

@section('title', "Objets de : " . $collection->nom_collection)

@section('content')
    <h1 class="collection-title">Titre de la collection : {{ $collection->nom_collection }}</h1>
    @if(auth()->id() === $collection->user_id)
        <form action="{{ route('collection.updateVisibility', $collection->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-primary">
                {{ $collection->visibilite ? 'Rendre Privée' : 'Rendre Publique' }}
            </button>
        </form>
        <a href="{{ route('collection.edit', $collection->id) }}" class="btn btn-primary">edit</a>
        <form action="{{ route('collection.destroy', $collection->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet collection ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-primary">
                <p>supprimer</p>
            </button>
        </form>
    @endif

    <div class="objet-container">
        @foreach($objetList as $objet)
            <div class="polaroid">
                <img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}" alt="{{ $objet->nom_objet }}" class="objet-image">
                <div class="polaroid-caption">
                    <p>{{ $objet->nom_objet }}</p>
                    <p class="objet-description">{{ $objet->description_objet }}</p>
                    @if(auth()->id() === $collection->user_id)
                    <a href="{{ route('collection.objet.edit', [$collection->id, $objet->id]) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('collection.objet.show', [$collection->id, $objet->id]) }}" class="btn btn-primary">show</a>
                        <form action="{{ route('collection.objet.destroy', [$collection->id, $objet->id]) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet collection ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-primary">
                                <p>supprimer</p>
                            </button>
                        </form>
                    @endif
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
