<form action="{{ $action }}" method="POST">
    @csrf
    @method($method ?? 'POST')

    <!-- Nom Collection -->
    <div class="mb-3">
        <label for="nom_collection" class="form-label">Nom de la collection:</label>
        <input type="text" class="form-control" id="nom_collection" name="nom_collection" value="{{ old('nom_collection', $collection->nom_collection ?? '') }}"required>
    </div>


    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Sauvegarder les modifications</button>
        <a href="{{ route('collection.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
    </div>
</form>