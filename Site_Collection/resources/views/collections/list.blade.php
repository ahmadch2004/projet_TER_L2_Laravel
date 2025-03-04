@extends('template')

@section('title', 'Gestion des Collections')

@section('content')
    <div class="user-management">
        <h1>Liste des Collections</h1>
        <a href="{{ route('collection.index', ['filter' => 'public']) }}" class="btn btn-primary">Collections Publiques</a>

        <div class="collections-container">
            <a href="{{ route('collection.create') }}" class="collection-box add-collection">
                <i class="fas fa-plus"></i>Nouvelle collection
            </a>

            @foreach($collectionList as $collection)
                @if($collection->user_id == auth()->id())
                    <div class="collection-box" onclick="window.location='{{ route('collection.objet.index', $collection->id) }}';" style="cursor: pointer;">
                        <i class="fas fa-folder"></i>
                        <a href="{{ route('collection.objet.index', $collection->id) }}" class="btn btn-info" title="Voir">
                            {{ $collection->nom_collection }}
                        </a>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endsection
