<form action="{{ $action }}" method="POST">
    @csrf
    @method($method ?? 'POST')

	<div class="form-row">
        <div class="form-group half-width">
            <label for="name">Nom :</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Sauvegarder les modifications</button>
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>

        
    </div>
</form>
