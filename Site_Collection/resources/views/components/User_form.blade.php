<form action="{{ $action }}" method="POST">
    @csrf
    @method($method ?? 'POST')

	<!-- Nom -->
    <div class="mb-3">
        <label for="name" class="form-label">Nom:</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name ?? '') }}">
    </div>
	
	<!-- Prenom -->
	<div class="mb-3">
        <label for="f_name" class="form-label">Prénom:</label>
        <input type="text" class="form-control" id="f_name" name="f_name" value="{{ old('f_name', $user->f_name ?? '') }}">
    </div>

	<!-- Email -->
    <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email ?? '') }}">
    </div>
	
	<!-- date de naissance -->
	<div class="mb-3">
        <label for="b_date" class="form-label">Date de naissance:</label>
        <input type="date" class="form-control" id="b_date" name="b_date" value="{{ old('b_date', $user->b_date ?? '') }}">
    </div>
	
	<!-- numéro de téléphone -->
	<div class="mb-3">
        <label for="ph_number" class="form-label">Numéro de téléphone:</label>
        <input type="ph_number" class="form-control" id="ph_number" name="ph_number" value="{{ old('ph_number', $user->ph_number ?? '') }}">
    </div>
	
	<!-- adresse -->
	<div class="mb-3">
        <label for="address" class="form-label">Adresse:</label>
        <input type="address" class="form-control" id="address" name="address" value="{{ old('address', $user->address ?? '') }}">
    </div>

	<!-- Role -->
    <div class="mb-3">
        <label for="role" class="form-label">Rôle:</label>
        <select class="form-select" id="role" name="role">
            @foreach($roles as $role)
                <option value="{{ $role->name }}" {{ isset($user) && $user->hasRole($role->name) ? 'selected' : '' }}>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Sauvegarder les modifications</button>
        <a href="{{ route('admin.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
    </div>
</form>
