@extends('template')

@section('content')
<div class="container">
    <h2>Proposer un échange</h2>

    @if (!isset($troc) || !$troc->exists)
        <x-troc_form :action="route('conversation.troc.store', $conversation)" :receveurId="$receveurId" :conversation="$conversation"
                :proposeurId="$proposeurId" 
                :objetsProposeur="$objetsProposeur" 
                :objetsReceveur="$objetsReceveur" 
                :collection_id_proposeur="$collection_id_proposeur" 
                :collection_id_receveur="$collection_id_receveur" />
    @else
        <x-troc_form :action="route('conversation.troc.update', [$conversation, $troc])" 
                :proposeurId="$proposeurId" 
                :receveurId="$receveurId" 
                :conversation="$conversation"
                :troc="$troc"
                :objetsProposeur="$objetsProposeur" 
                :objetsReceveur="$objetsReceveur" 
                :collection_id_proposeur="$troc->collection_id_proposeur" 
                :collection_id_receveur="$troc->collection_id_receveur" />
    @endif
</div>
@endsection
