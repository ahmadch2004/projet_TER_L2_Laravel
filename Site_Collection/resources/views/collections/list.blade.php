@extends('template')

@section('title', 'Gestion des Collections')

@section('content')
    <a href="{{route('collection.create')}}" class="btn btn-sm btn-primary mb-1 me-1">  
        Nouvelle Collection
    </a>
    <ul>
        @foreach($collectionList as $collection)
            @if($collection->user_id == auth()->id())
            <li>{{ $collection->nom_collection }}</li>
            @endif
        @endforeach
    </ul>

@endsection