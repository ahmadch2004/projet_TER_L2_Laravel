@extends('template')

@section('content')
<div class="container">
    <h2>Proposer un échange</h2>

    <x-troc_form :action="route('troc.store', $conversation)" :receveurId="$receveurId" :conversation="$conversation"
             :objetsProposeur="$objetsProposeur" 
             :objetsReceveur="$objetsReceveur" 
             :collection_id_proposeur="$collection_id_proposeur" 
             :collection_id_receveur="$collection_id_receveur" />

</div>
@endsection
