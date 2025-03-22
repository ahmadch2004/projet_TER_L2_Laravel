@props([
    'action',
    'troc',
    'receveurId',
    'proposeurId',
    'conversation',
    'objetsProposeur' => [],
    'objetsReceveur' => [],
    'collection_id_proposeur' => null,
    'collection_id_receveur' => null,
])

<form action="{{ $action }}" method="POST">
    @csrf
    @method(isset($troc) ? 'PATCH' : 'POST')

    <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
    <input type="hidden" name="proposeur_id" value="{{ $proposeurId}}">
    <input type="hidden" name="receveur_id" value="{{ $receveurId }}">
    <input type="hidden" name="collection_id_proposeur" value="{{ $collection_id_proposeur }}">
    <input type="hidden" name="collection_id_receveur" value="{{ $collection_id_receveur }}">

    @php
        $proposeur = App\Models\User::find($proposeurId);
        $receveur = App\Models\User::find($receveurId);
        $collection_proposeur = App\Models\Collection::find($collection_id_proposeur);
        $collection_receveur = App\Models\Collection::find($collection_id_receveur);
    @endphp

    <h3>Objets de la collection : {{ $collection_proposeur->nom_collection }}</h3>
    @foreach ($objetsProposeur as $objet)
        <label>
            <input type="checkbox" name="objets_proposeur[]" value="{{ $objet->id }}" 
                {{ isset($troc) && in_array($objet->id, $troc->objetsProposeur->pluck('id')->toArray()) ? 'checked' : (in_array($objet->id, old('objets_proposeur', [])) ? 'checked' : '') }}>
                {{ $objet->nom_objet }}
        </label><br>
    @endforeach

    <h3>Objets de {{$receveur->name}}, de la collection : {{ $collection_receveur->nom_collection }}</h3>
    @foreach ($objetsReceveur as $objet)
        <label>
        <input type="checkbox" name="objets_receveur[]" value="{{ $objet->id }}" 
            {{ isset($troc) && in_array($objet->id, $troc->objetsReceveur->pluck('id')->toArray()) ? 'checked' : (in_array($objet->id, old('objets_receveur', [])) ? 'checked' : '') }}>
            {{ $objet->nom_objet }}
        </label><br>
    @endforeach

    <button type="submit">Proposer l'échange</button>
</form>