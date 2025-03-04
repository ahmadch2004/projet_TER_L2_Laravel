@extends('template')

@section('title') Modifier un objet @endsection

@section('content')
    <div class="user-details container">
        <div class="card">
            <div class="card-header text-center">
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <x-objet_form :collection="$collection" :action="route('collection.objet.update', [$collection->id, $objet->id])" :method="'PUT'" :return="route('collection.objet.index', $collection->id)" :objet="$objet" />
            </div>
            <div class="card-footer text-right">
                <a href="{{ route('collection.objet.index', $collection->id) }}" class="btn btn-secondary">Retour</a>
            </div>
        </div>
    </div>
@endsection
