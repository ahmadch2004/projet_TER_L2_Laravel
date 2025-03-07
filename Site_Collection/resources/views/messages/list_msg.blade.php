<!-- resources/views/messages/index.blade.php -->

@extends('template')

@section('title', 'Messages')

@section('content')
    <h1>Messages de la conversation</h1>

    <div class="messages-container">
        @if($messageList->isEmpty())
            <p>Aucun message trouvé dans cette conversation.</p>
        @else
        <ul>
            @foreach($messageList as $message)
                <div class="message">
                    <p><strong>{{ $message->user->name }} :</strong> {{ $message->message }}</p>
                    <p><em>{{ $message->created_at->diffForHumans() }}</em></p>
                </div>
            @endforeach
        </ul>
        @endif
    </div>

    <div class="message-form">
        <a href="{{ route('conversation.message.create', $conversation->id) }}" class="btn btn-success">Envoyer un message</a>
    </div>
@endsection
