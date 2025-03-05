@extends('template')

@section('title', 'Détails du Message')

@section('content')
    <h1>Détails du Message</h1>

    <div class="message">
        <p><strong>{{ $message->user->name }} :</strong> {{ $message->message }}</p>
        <p><em>{{ $message->created_at->diffForHumans() }}</em></p>

        <!-- Bouton pour marquer comme lu -->
        @if(!$message->lu)
            <form action="{{ route('messages.markAsRead', $message->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-primary">Marquer comme lu</button>
            </form>
        @endif
    </div>

    <a href="{{ route('messages.index', $message->conversation_id) }}" class="btn btn-secondary">Retour à la conversation</a>
@endsection
