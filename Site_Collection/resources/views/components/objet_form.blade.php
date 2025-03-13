<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($objet) @method('PUT') @endisset

    <input type="hidden" name="collection_id" value="{{ $collection->id }}">

        <!-- Nom de l'objet -->
        <div class="mb-3">
            <label for="nom_objet" class="form-label">Nom de l'objet:</label>
            <input type="text" class="form-control" id="nom_objet" name="nom_objet" value="{{ old('nom_objet', $objet->nom_objet ?? '') }}" required>
        </div>

        <!-- Description de l'objet -->
        <div class="mb-3">
            <label for="description_objet" class="form-label">Description de l'objet:</label>
            <textarea class="form-control" id="description_objet" name="description_objet" required>{{ old('description_objet', $objet->description_objet ?? '') }}</textarea>
        </div>

        <!-- Image de l'objet -->
        <div class="mb-3">
            <label for="image" class="form-label">Image de l'objet:</label>
            @if(isset($objet->image))
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $objet->image) }}" alt="Image actuelle" width="100">
                </div>
                <input type="file" class="form-control" id="image" name="image" style="display: none;">
            @else
                <input type="file" class="form-control" id="image" name="image" required>
            @endif
        </div>

    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Sauvegarder les modifications</button>
        <a href="{{ route('collection.objet.index', $collection->id) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>

    </div>
</form>
