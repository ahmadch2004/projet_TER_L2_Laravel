<form action="{{ $action }}" method="POST" class="troc-selection-form">
    @csrf
    @method(isset($troc) ? 'PATCH' : 'POST')

    <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
    <input type="hidden" name="proposeur_id" value="{{ $proposeurId }}">
    <input type="hidden" name="receveur_id" value="{{ $receveurId }}">

    <div class="form-section">
        <label for="collection_id_proposeur" class="form-label">
            📁 Collection du Proposeur
        </label>
        <select name="collection_id_proposeur" id="collection_id_proposeur" class="form-select" required>
            <option value="">-- Sélectionner une collection --</option>
            @foreach ($collectionsProposeur as $collection)
                <option value="{{ $collection->id }}"
                    {{ isset($troc) && $troc->collection_id_proposeur == $collection->id ? 'selected' : '' }}>
                    {{ $collection->nom_collection }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-section">
        <label for="collection_id_receveur" class="form-label">
            📂 Collection du Receveur
        </label>
        <select name="collection_id_receveur" id="collection_id_receveur" class="form-select" required>
            <option value="">-- Sélectionner une collection --</option>
            @foreach ($collectionsReceveur as $collection)
                <option value="{{ $collection->id }}"
                    {{ isset($troc) && $troc->collection_id_receveur == $collection->id ? 'selected' : '' }}>
                    {{ $collection->nom_collection }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="popup-buttons">
        <button type="submit" class="btn btn-primary">✅ Valider les collections</button>
    </div>
</form>
