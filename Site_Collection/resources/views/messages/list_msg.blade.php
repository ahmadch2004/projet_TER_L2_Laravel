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

        <div class="message-form">
            <x-message_form :action="route('conversation.message.store', $conversation->id)" :conversation="$conversation"/>
        </div>

        @if(!$proposeur->hasRole('expert') && !$receveur->hasRole('expert'))
            <div class="create-conversation">
                <button class="btn btn-primary open-modal" data-target="popup-selec-collections">Créer un troc</button>
            </div>
        @endif
    </div>

        <!-- POPUP Sélection des collections -->
    <div class="popup-overlay" id="popup-selec-collections" style="display: none;">
        <div class="popup">
            <h1>Sélectionner les collections</h1>
            <x-selec_collection_form
                :action="route('conversation.troc.selectCollections_create', $conversation)"
                :receveurId="$receveur->id"
                :proposeurId="$proposeur->id"
                :conversation="$conversation"
                :collectionsProposeur="$collectionsProposeur"
                :collectionsReceveur="$collectionsReceveur"
            />
            <button type="button" class="btn btn-secondary close-modal">Annuler</button>
        </div>
    </div>

    <!-- POPUP Sélection des objets -->
    @if(isset($collection_id_proposeur) && isset($collection_id_receveur))
        <div class="popup-overlay" id="popup-selec-objets" style="display: none;">
            <div class="popup">
                <h2>Proposer l’échange</h2>
                <x-troc_form
                    :action="route('conversation.troc.store', $conversation)"
                    :receveurId="$receveur->id"
                    :proposeurId="$proposeur->id"
                    :conversation="$conversation"
                    :objetsProposeur="$objetsProposeur"
                    :objetsReceveur="$objetsReceveur"
                    :collection_id_proposeur="$collection_id_proposeur"
                    :collection_id_receveur="$collection_id_receveur"
                />
                <button type="button" class="btn btn-secondary close-modal">Annuler</button>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            console.log("📦 JS des popups Troc chargé");


            document.querySelectorAll(".open-modal").forEach(button => {
                button.addEventListener("click", function () {
                    const modalId = this.getAttribute("data-target");
                    const modal = document.getElementById(modalId);
                    if (modal) modal.style.display = "flex";
                    else console.error("❌ Pop-up non trouvée:", modalId);
                });
            });


            document.querySelectorAll(".close-modal").forEach(button => {
                button.addEventListener("click", function () {
                    const modal = this.closest(".popup-overlay");
                    if (modal) modal.style.display = "none";
                });
            });
        });
    </script>
@endsection
