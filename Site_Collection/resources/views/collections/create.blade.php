@extends('template')

@section('title', 'Créer une Collection')

@section('content')
    <div class="collection-create-container">
        <div class="collection-create-card">
            <h2 class="collection-create-title">Créer une nouvelle collection</h2>

            <x-collection_form :user="$user" :collection="$collection" :action="route('collection.store')" :return="route('collection.index')"/>

        </div>
    </div>
@endsection
