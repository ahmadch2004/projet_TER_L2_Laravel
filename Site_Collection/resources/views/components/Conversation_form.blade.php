<form action="{{ $action }}" method="POST">
    @csrf
    @method($method ?? 'POST')

	<!-- Nom de la conversation -->
    <div class="mb-3">
        <label for="nom_conv" class="form-label">Nom de la conversation :</label>
        <input type="text" class="form-control" id="nom_conv" name="nom_conv" required>
    </div>

    <!-- Sélection de l'utilisateur -->
    <div class="mb-3">
        <label for="user_id" class="form-label">Choisir un utilisateur :</label>
        <select class="form-control" id="user_id" name="user_id" required>
            @foreach($userList as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
    </div>
</form>
