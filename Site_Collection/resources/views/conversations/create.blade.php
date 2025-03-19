@extends('template')

@section('title', 'Créer conversation')

@section('content')
<div class="conversation-form-container">
    <h1>Créer une conversation</h1>

    <x-conversation_form :action="url('conversation')" :return="url('conversation')" :userList="$userList"/>
</div>

@endsection
