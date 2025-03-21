@props([
    'action',
    'receveurId',
    'conversation',
    'objetsProposeur' => [],
    'objetsReceveur' => [],
    'collection_id_proposeur' => null,
    'collection_id_receveur' => null,
])

<form id="trocForm" action="{{ route('troc.store', $conversation) }}" method="POST">
    @csrf

    <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
    <input type="hidden" name="proposeur_id" value="{{ auth()->user()->id }}">
    <input type="hidden" name="receveur_id" value="{{ $receveurId }}">
    <input type="hidden" name="collection_id_proposeur" value="{{ $collection_id_proposeur }}">
    <input type="hidden" name="collection_id_receveur" value="{{ $collection_id_receveur }}">
    @php
    $collection_proposeur = App\Models\Collection::where('id', $collection_id_proposeur)->where('user_id', auth()->user()->id)->first();
    $receveur = App\Models\User::find($receveurId);
    $collection_receveur = App\Models\Collection::where('id', $collection_id_receveur)->where('user_id', $receveur->id)->first();
    @endphp

    <h3>Objets de la collection : {{ $collection_proposeur->nom_collection }}</h3>
    @foreach ($objetsProposeur as $objet)
        <label>
            <input type="checkbox" name="objets_proposeur[]" value="{{ $objet->id }}">
            {{ $objet->nom_objet }}
        </label><br>
    @endforeach

    <h3>Objets de {{$receveur->name}}, de la collection : {{ $collection_receveur->nom_collection }}</h3>
    @foreach ($objetsReceveur as $objet)
        <label>
            <input type="checkbox" name="objets_receveur[]" value="{{ $objet->id }}">
            {{ $objet->nom_objet }}
        </label><br>
    @endforeach

    <button type="submit">Proposer l'échange</button>
</form>
