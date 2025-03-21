<form id="collectionForm" action="{{ route('troc.selectCollections', $conversation) }}" method="POST">
            @csrf

            <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
            <input type="hidden" name="proposeur_id" value="{{ auth()->user()->id }}">
            <input type="hidden" name="receveur_id" value="{{ $receveurId }}">

            <h3>Sélectionner les collections</h3>

            <!-- Collection du proposeur -->
            <label for="collection_id_proposeur">Collection du Proposeur</label>
            <select name="collection_id_proposeur" id="collection_id_proposeur">
                <option value="">Sélectionner une collection</option>
                @foreach ($collectionsProposeur as $collection)
                    <option value="{{ $collection->id }}" {{ old('collection_id_proposeur') == $collection->id ? 'selected' : '' }}>{{ $collection->nom_collection }}</option>
                @endforeach
            </select>

            <!-- Collection du receveur -->
            <label for="collection_id_receveur">Collection du Receveur</label>
            <select name="collection_id_receveur" id="collection_id_receveur">
                <option value="">Sélectionner une collection</option>
                @foreach ($collectionsReceveur as $collection)
                    <option value="{{ $collection->id }}" {{ old('collection_id_receveur') == $collection->id ? 'selected' : '' }}>{{ $collection->nom_collection }}</option>
                @endforeach
            </select>

            <!-- Bouton de validation pour passer à la sélection des objets -->
            <button type="submit">Sélectionner les collections et continuer</button>
        </form>