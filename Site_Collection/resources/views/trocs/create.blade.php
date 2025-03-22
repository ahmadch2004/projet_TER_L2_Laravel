@extends('template')

@section('title', 'Proposer un échange')

@section('content')
    <div class="troc-container">
        <x-selec_collection_form :action="route('conversation.troc.selectCollections_create', $conversation)" :receveurId="$receveurId" 
            :proposeurId="$proposeurId"
            :conversation="$conversation"
            :collectionsProposeur="$collectionsProposeur" 
            :collectionsReceveur="$collectionsReceveur"/>

    </div>
@endsection
