@extends('template')

@section('title', 'Gestion des Collections publique')

@section('content')
    <div class="user-management">
        <h1>Collection publiques</h1>

            @foreach($collectionList as $collection)
                    <div class="collection-box" onclick="window.location='{{ route('collection.objet.index', $collection->id) }}';" style="cursor: pointer;">
                        <i class="fas fa-folder"></i>
                        <a href="{{ route('collection.objet.index', $collection->id) }}" class="btn btn-info" title="Voir">
                            {{ $collection->nom_collection }}
                        </a>
                    </div>
            @endforeach
        </div>
    </div>
@endsection
