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
                        <p class="message-text">{{ $message->message }}</p>
                    </div>
                @endforeach
            @endif
        </div>
        <div class="message-form">
            <x-message_form :action="route('conversation.message.store', $conversation->id)" :conversation="$conversation"/>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function scrollToBottom() {
            const messagesList = document.getElementById("messages-list");
            messagesList.scrollTop = messagesList.scrollHeight;
        }
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.querySelector(".message-form form");
            const messagesList = document.getElementById("messages-list");
            scrollToBottom();

            form.addEventListener("submit", function (e) {
                e.preventDefault();

                let formData = new FormData(form);
                let messageInput = document.getElementById("message");

                let newMessage = document.createElement("div");
                newMessage.classList.add("message", "sent");
                newMessage.innerHTML = `
                    <div class="message-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span class="message-time">À l'instant</span>
                    </div>
                    <p class="message-text">${messageInput.value}</p>
                `;
                messagesList.appendChild(newMessage);

                scrollToBottom();

                messageInput.value = "";

                fetch(form.action, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
                        "Accept": "application/json"
                    },
                    body: formData
                })
                    .catch(error => console.error("Erreur:", error));
            });
        });
    </script>
@endsection

