@extends('template')

@section('title', "Proposition d'échange")

@section('content')

    @php
        $proposeur = App\Models\User::find($troc->proposeur_id);
        $receveur = App\Models\User::find($troc->receveur_id);
        $collectionProposeur = App\Models\Collection::find($troc->collection_id_proposeur);
        $collectionReceveur = App\Models\Collection::find($troc->collection_id_receveur);
    @endphp

    <div class="exchange-container">
        <h2 class="text-center">💱 Proposition d'échange</h2>


        <div class="exchange-section">
            <h3>Collection "{{$collectionProposeur->nom_collection}}" de "{{$proposeur->name}}"</h3>
            <div class="object-list">
                @foreach($troc->objetsProposeur as $objet)
                    <div class="object-card">
                        <img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}" alt="{{ $objet->nom_objet }}">
                        <p>{{ $objet->nom_objet }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="exchange-section">
        <h3>Collection "{{$collectionReceveur->nom_collection}}" de "{{$receveur->name}}"</h3>
            <div class="object-list">
                @foreach($troc->objetsReceveur as $objet)
                    <div class="object-card">
                        <img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}" alt="{{ $objet->nom_objet }}">
                        <p>{{ $objet->nom_objet }}</p>
                    </div>
                @endforeach
            </div>
        </div>


        <div class="action-buttons">
            @if($troc->receveur_id == auth()->id() && $troc->statut ==='en attente')
                <form method="POST" action="{{ route('conversation.troc.update', [$conversation, $troc]) }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" name="action" value="accept" class="btn btn-success">✅ Accepter</button>
                    <button type="submit" name="action" value="decline" class="btn btn-danger">🙅‍♂️ Refuser</button>
                </form>
                <a href="{{ route('conversation.troc.edit', [$conversation, $troc]) }}" class="btn btn-primary">📝 Modifier</a>
            @elseif($troc->proposeur_id == auth()->id() && $troc->statut !== 'accepté')
                <p>⌛ En attente de la décision du receveur...</p>
            @elseif($troc->statut === 'accepté')
                <p>✅ Troc déjà accepté.</p>
            @elseif($troc->statut === 'refusé')
                <p>❌ Troc a été refusé.</p>
            @endif
        </div>

        <div class="text-center">
            <a href="{{ route('conversation.message.index', $conversation->id) }}" class="btn btn-secondary">💬 Revenir à la conversation</a>
        </div>
    </div>
@endsection
