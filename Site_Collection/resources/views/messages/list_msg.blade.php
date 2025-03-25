@extends('template')

@section('title', 'Messages')

@section('content')
    @php
        $proposeur = auth()->user();
        $receveur = $conversation->participants->where('id', '!=', $proposeur->id)->first();
        $collectionsProposeur = $proposeur->collections;
        $collectionsReceveur = $receveur->collections;
    @endphp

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
                        <p class="message-text">{!! $message->message !!}</p>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="message-bottom">
            <div class="message-form">
                <x-message_form :action="route('conversation.message.store', $conversation->id)" :conversation="$conversation"/>
            </div>

            @if(!$proposeur->hasRole('expert') && !$receveur->hasRole('expert'))
                <div class="create-troc">
                    <button class="btn btn-create open-modal" data-target="popup-selec-collections">🤝 Créer un troc</button>
                </div>
            @endif
        </div>
    </div>

    <!-- POPUP -->
    <div class="popup-overlay" id="popup-selec-collections" style="display: none;">
        <div class="popup">
            <x-selec_collection_form
                :action="route('conversation.troc.selectCollections_create', $conversation)"
                :receveurId="$receveur->id"
                :proposeurId="$proposeur->id"
                :conversation="$conversation"
                :collectionsProposeur="$collectionsProposeur"
                :collectionsReceveur="$collectionsReceveur"
            />
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/messages.js') }}"></script>
@endsection
