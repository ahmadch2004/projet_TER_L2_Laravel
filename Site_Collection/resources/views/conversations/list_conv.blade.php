@extends('template')

@section('title', 'Mes Conversations')

@section('content')
    <h1>Mes Conversations</h1>

    @if($conversationList->isEmpty())
        <p>Aucune conversation trouvée.</p>
    @else
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Nom de la conversation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($conversationList as $conversation)
                    <tr>
                        <td>{{ $conversation->nom_conv }}</td>
                        <td>
                            <a href="{{ route('conversation.message.index', $conversation->id) }}">Voir les messages</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p>
        <a href="{{ route('conversation.create') }}">Créer une nouvelle conversation</a>
    </p>
@endsection
