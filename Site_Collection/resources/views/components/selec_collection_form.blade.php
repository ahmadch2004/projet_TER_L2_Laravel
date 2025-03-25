<form action="{{ $action }}" method="POST" class="troc-selection-form">
    @csrf
    @method(isset($troc) ? 'PATCH' : 'POST')

    <h2 style="text-align: center; font-weight: bold; margin-bottom: 1rem;">
        🗂️ Sélectionner les collections
    </h2>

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
                @if($collection->visibilite)
                    <option value="{{ $collection->id }}"
                        {{ isset($troc) && $troc->collection_id_proposeur == $collection->id ? 'selected' : '' }}>
                        {{ $collection->nom_collection }}
                    </option>
                @endif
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
                @if($collection->visibilite)
                    <option value="{{ $collection->id }}"
                        {{ isset($troc) && $troc->collection_id_receveur == $collection->id ? 'selected' : '' }}>
                        {{ $collection->nom_collection }}
                    </option>
                @endif
            @endforeach
        </select>
    </div>

    <div class="collection-buttons">
        <button type="submit" class="btn btn-validate">✅ Valider les collections</button>
        <button type="button" class="btn btn-cancel close-modal">Annuler</button>
    </div>
</form>
