@extends('template')

@section('title', 'Messages')

@section('content')
    <div class="messages-container">
        <h1>💬 Conversation : {{ $conversation->nom_conv }}</h1>
        <div class="messages-list" id="messages-list">
            @if($messageList->isEmpty())
                <p class="no-messages">Aucun message trouvé dans cette conversation.</p>
            @else
                @foreach($messageList as $message)
                    <div class="message @if($message->user_id === auth()->id()) sent @else received @endif">
                        <div class="message-info">
                            <strong>{{ $message->user->name }}</strong>
                            <span class="message-time">{{ $message->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="message-text">{!! $message->message !!}   </p>
                    </div>
                @endforeach
            @endif
        </div>
        <div class="message-form">
            <x-message_form :action="route('conversation.message.store', $conversation->id)" :conversation="$conversation"/>
        </div>
        <div class="create-conversation">
            <a href="{{ route('conversation.troc.create', $conversation->id) }}">Créer un troc</a>
        </div>
    </div>
@endsection

