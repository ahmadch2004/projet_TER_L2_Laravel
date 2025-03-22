@extends('template')

@section('content')
    <div class="container">
        <h2>Modifier le Troc</h2>

        <x-selec_collection_form id="collectionForm" :action="route('conversation.troc.selectCollections', [$conversation, $troc])" 
            :receveurId="$receveurId" 
            :proposeurId="$proposeurId" 
            :troc="$troc" 
            :conversation="$conversation"
            :collectionsProposeur="$collectionsProposeur" 
            :collectionsReceveur="$collectionsReceveur" />
    </div>
@endsection
