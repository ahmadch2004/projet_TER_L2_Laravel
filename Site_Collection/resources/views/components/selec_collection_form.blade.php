<form action="{{ $action }}" method="POST">
    @csrf
    @method(isset($troc) ? 'PATCH' : 'POST')

    <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
    <input type="hidden" name="proposeur_id" value="{{ $proposeurId }}">
    <input type="hidden" name="receveur_id" value="{{ $receveurId }}">

    <h3>Sélectionner les collections</h3>

    <label for="collection_id_proposeur">Collection du Proposeur</label>
    <select name="collection_id_proposeur" id="collection_id_proposeur">
        <option value="">Sélectionner une collection</option>
        @foreach ($collectionsProposeur as $collection)
            <option value="{{ $collection->id }}" 
                {{ isset($troc) && $troc->collection_id_proposeur == $collection->id ? 'selected' : '' }}>
                {{ $collection->nom_collection }}
            </option>
        @endforeach
    </select>

    <label for="collection_id_receveur">Collection du Receveur</label>
    <select name="collection_id_receveur" id="collection_id_receveur">
        <option value="">Sélectionner une collection</option>
            @foreach ($collectionsReceveur as $collection)
                <option value="{{ $collection->id }}" 
                    {{ isset($troc) && $troc->collection_id_receveur == $collection->id ? 'selected' : '' }}>
                    {{ $collection->nom_collection }}
                </option>
            @endforeach
    </select>
    
    <button type="submit">Sélectionner les collections et continuer</button>
</form>
        