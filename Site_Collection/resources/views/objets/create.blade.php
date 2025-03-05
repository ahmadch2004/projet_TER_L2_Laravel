@extends('template')

@section('title', 'Ajouter un Objet')

@section('content')
    <div class="collection-create-container">
        <div class="collection-create-card">
            <h2 class="collection-create-title">Créer un objet</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <x-objet_form :action="route('collection.objet.store', $collection->id)" :return="route('collection.objet.index', $collection->id)" 
                          :collection="$collection"/>
        </div>
    </div>
@endsection
