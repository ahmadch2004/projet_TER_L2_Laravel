<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($objet) @method('PUT') @endisset

    <input type="hidden" name="collection_id" value="{{ $collection->id }}">


    <div class="mb-3">
        <label for="nom_objet" class="form-label">Nom de l'objet :</label>
        <input type="text" class="form-control" id="nom_objet" name="nom_objet"
               value="{{ old('nom_objet', $objet->nom_objet ?? '') }}" required>
    </div>


    <div class="mb-3">
        <label for="description_objet" class="form-label">Description de l'objet :</label>
        <textarea class="form-control" id="description_objet" name="description_objet" rows="3" required>{{ old('description_objet', $objet->description_objet ?? '') }}</textarea>
    </div>


    <div class="mb-3">
        <label class="form-label">📷 Image de l'objet :</label>

        @if(isset($objet->image))
            <div class="row g-2 align-items-center">
                <div class="col-auto">
                    <img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}"
                         alt="Image actuelle"
                         class="img-thumbnail"
                         style="max-width: 120px;">
                </div>
                <div class="col">
                    <label for="image" class="form-label">Changer l’image :</label>
                    <input type="file" class="form-control" id="image" name="image">
                    <small class="text-muted">Laisser vide pour garder l’image actuelle.</small>
                </div>
            </div>
        @else
            <input type="file" class="form-control" id="image" name="image" required>
        @endif
    </div>


    <div class="d-flex justify-content-between align-items-center mt-4">
        <button type="submit" class="btn btn-primary">💾 Sauvegarder les modifications</button>
    </div>
</form>
