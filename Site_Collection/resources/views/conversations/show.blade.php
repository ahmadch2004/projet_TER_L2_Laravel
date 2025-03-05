@extends('template')

@section('content')
    <h1>Conversation : {{ $conversation->name }}</h1>
    
    <div class="messages">
        @foreach($conversation->messages as $message)
            <div class="message">
                <p><strong>{{ $message->user->name }}</strong>: {{ $message->message }}</p>
            </div>
        @endforeach
    </div>

    <!-- Formulaire pour ajouter un message -->
    <form action="{{ route('message.store', $conversation->id) }}" method="POST">
        @csrf
        <textarea name="message" required></textarea>
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
@endsection
