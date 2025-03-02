@extends('template')

@section('title', 'Gestion des Collections')

@section('content')
    <div class="user-management">
        <h1>Liste des Collections</h1>

        <div class="collections-container">
            <a href="{{ route('collection.create') }}" class="collection-box add-collection">
                <i class="fas fa-plus"></i>
                <p>Nouvelle collection</p>
            </a>

            @foreach($collectionList as $collection)
                @if($collection->user_id == auth()->id())
                    <div class="collection-box">
                        <i class="fas fa-folder"></i>
                        <p>{{ $collection->nom_collection }}</p>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endsection
