@extends('template')

@section('title') Modifier un utilisateur @endsection

@section('content')
    <div class="user-details container">
        <div class="card">
            <div class="card-header text-center">
                <h4>Modifier l'utilisateur : {{ $admin->name }}</h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ url('admin', $admin->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <div class="form-group half-width">
                            <label for="name">Nom :</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $admin->name) }}" required>
                        </div>

                        <div class="form-group half-width">
                            <label for="firstname">Prénom :</label>
                            <input type="text" id="firstname" name="f_name" value="{{ old('f_name', $admin->f_name) }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email :</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $admin->email) }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group half-width">
                            <label for="birthdate">Date de naissance :</label>
                            <input type="date" id="birthdate" name="b_date" value="{{ old('b_date', $admin->b_date) }}" required>
                        </div>

                        <div class="form-group half-width">
                            <label for="phone">Numéro de téléphone :</label>
                            <input type="text" id="phone" name="ph_number" value="{{ old('ph_number', $admin->ph_number) }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Adresse :</label>
                        <textarea id="address" name="address" required>{{ old('address', $admin->address) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="role">Rôle :</label>
                        <select id="role" name="role">
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ $admin->hasRole($role->name) ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </form>
            </div>
            <div class="card-footer text-right">
                <a href="{{ route('admin.index') }}" class="btn btn-secondary">Retour</a>
            </div>
        </div>
    </div>
@endsection
