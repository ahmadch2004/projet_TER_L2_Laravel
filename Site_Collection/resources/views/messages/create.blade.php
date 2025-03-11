@extends('template')

@section('title', 'Envoyer un Message')

@section('content')
    <h1>Envoyer un message</h1>

    <x-message_form :action="route('conversation.message.store', $conversation->id)" :return="route('conversation.message.index', $conversation->id)" :conversation="$conversation"/>

@endsection
conversation.message