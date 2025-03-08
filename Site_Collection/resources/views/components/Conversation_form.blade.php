@extends('template')

@section('title', 'Créer une Conversation')

@section('content')
    <div class="conversation-form-container">
        <h1>Créer une Nouvelle Conversation</h1>

        <form action="{{ $action }}" method="POST" class="conversation-form">
            @csrf
            @method($method ?? 'POST')

            <div class="input-group">
                <label for="nom_conv" class="form-label">Nom de la conversation :</label>
                <div class="input-wrapper">
                    <i class="bi bi-chat-dots"></i>
                    <input type="text" id="nom_conv" name="nom_conv" placeholder="Ex: Echange carte magic" required>
                </div>
            </div>

            <!-- Sélection de l'utilisateur -->
            <div class="input-group">
                <label for="user_id" class="form-label">Choisir un utilisateur :</label>
                <select id="user_id" name="user_id" required>
                    @foreach($userList as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-submit">✅ Créer</button>
                <a href="{{ route('conversation.index') }}" class="btn-cancel">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
            </div>
        </form>
    </div>
@endsection

