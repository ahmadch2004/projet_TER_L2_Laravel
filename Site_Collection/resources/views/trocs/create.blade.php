@extends('template')

@section('title', 'Proposer un échange')

@section('content')
    <div class="troc-container">
        <!-- Formulaire de sélection des collections -->
        <x-selec_collection_form :action="route('troc.selectCollections', $conversation)" :receveurId="$receveurId" 
            :conversation="$conversation"
            :collectionsProposeur="$collectionsProposeur" 
            :collectionsReceveur="$collectionsReceveur"/>

    </div>
@endsection
