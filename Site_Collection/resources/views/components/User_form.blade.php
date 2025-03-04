<form action="{{ $action }}" method="POST">
    @csrf
    @method($method ?? 'POST')

	<div class="form-row">
                        <div class="form-group half-width">
                            <label for="name">Nom :</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="form-group half-width">
                            <label for="firstname">Prénom :</label>
                            <input type="text" id="firstname" name="f_name" value="{{ old('f_name', $user->f_name) }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email :</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group half-width">
                            <label for="birthdate">Date de naissance :</label>
                            <input type="date" id="birthdate" name="b_date" value="{{ old('b_date', $user->b_date) }}" required>
                        </div>

                        <div class="form-group half-width">
                            <label for="phone">Numéro de téléphone :</label>
                            <input type="text" id="phone" name="ph_number" value="{{ old('ph_number', $user->ph_number) }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Adresse :</label>
                        <textarea id="address" name="address" required>{{ old('address', $user->address) }}</textarea>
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
