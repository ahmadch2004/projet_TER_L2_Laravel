@extends('template')

@section('title', 'Mes Conversations')

@section('content')
    <div class="conversation-container">
        <h1>💬 Mes Conversations</h1>

        @if(isset($conversationList) && $conversationList->isEmpty())
            <p class="no-conversations">Aucune conversation trouvée.</p>
        @else
            <div class="conversation-grid">
                @foreach($conversationList as $conversation)
                    <div class="conversation-card">
                        <h2>{{ $conversation->nom_conv }}</h2>
                        <h4>utilisateur : {{ $conversation->participants->where('id', '!=', auth()->id())->first()->name ?? 'Utilisateur inconnu' }}</h4>
                        <a href="{{ route('conversation.message.index', $conversation->id) }}" class="btn-primary">
                            📩 Voir les messages
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="create-conversation">
            <a href="{{ route('conversation.create') }}" class="btn-create">➕ Nouvelle Conversation</a>
        </div>
    </div>
@endsection
