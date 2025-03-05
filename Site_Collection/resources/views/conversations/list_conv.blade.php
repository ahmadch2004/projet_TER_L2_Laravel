@extends('template')

@section('title', 'Mes Conversations')

@section('content')
    <h1>Mes Conversations</h1>

    @if($conversationList->isEmpty())
        <p>Aucune conversation trouvée.</p>
    @else
        <ul>
            @foreach($conversationList as $conversation)
                <li>
                <a href="{{ route('conversation.message.index', $conversation->id) }}">Voir les messages</a>
                        {{ $conversation->nom_conv }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('conversation.create') }}" class="btn btn-primary">Créer une nouvelle conversation</a>
@endsection
