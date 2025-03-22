@extends('template')

@section('content')
<div class="container">
    <h2>Proposition d'échange</h2>
    
    <h3>Collection du Proposeur</h3>
    <ul>
        @foreach($troc->objetsProposeur as $objet)
            <li>{{ $objet->nom_objet }}</li>
        @endforeach
    </ul>

    <h3>Collection du Receveur</h3>
    <ul>
        @foreach($troc->objetsReceveur as $objet)
            <li>{{ $objet->nom_objet }}</li>
        @endforeach
    </ul>
    @if($troc->receveur_id == auth()->user()->id && $troc->statut !== 'accepté')
        <form method="POST" action="{{ route('conversation.troc.update', [$conversation, $troc]) }}">
            @csrf
            @method('PUT')
        
            <button type="submit" name="action" value="accept">✅ Accepter</button>
            <button type="submit" name="action" value="decline">❌ Refuser</button>
            <a href="{{ route('conversation.troc.edit', [$conversation, $troc]) }}">📝 Modifier</a>
        </form>
    @elseif($troc->proposeur_id == auth()->user()->id && $troc->statut !== 'accepté')
        <p>En attente de la décision du receveur...</p>
    @elseif($troc->statut === 'accepté')
        <p>Troc déjà accepté.</p>
    @endif
    <a href="{{ route('conversation.message.index', $conversation->id) }}">💬 Revenir à la conversation</a>
@endsection