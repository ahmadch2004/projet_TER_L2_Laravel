@extends('template')

@section('title', 'Proposer un échange')

@section('content')
    <div class="troc-container">
        
    <x-troc_form :action="route('troc.store', $conversation)" :collectionsProposeur="$collectionsProposeur" :collectionsReceveur="$collectionsReceveur" />

@endsection
