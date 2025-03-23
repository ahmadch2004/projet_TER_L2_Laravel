@extends('template')

@section('title', 'Modifier le troc')

@section('content')
    <div class="troc-edit-container">
        <h2 class="edit-title">♻️ Modifier une proposition d’échange</h2>

        <div class="troc-edit-box">
            <x-selec_collection_form
                :action="route('conversation.troc.selectCollections', [$conversation, $troc])"
                :receveurId="$receveurId"
                :proposeurId="$proposeurId"
                :troc="$troc"
                :conversation="$conversation"
                :collectionsProposeur="$collectionsProposeur"
                :collectionsReceveur="$collectionsReceveur"
            />
        </div>

        <div class="edit-back">
            <a href="{{ route('conversation.message.index', $conversation->id) }}" class="btn btn-secondary">💬 Revenir à la conversation</a>
        </div>
    </div>
@endsection
