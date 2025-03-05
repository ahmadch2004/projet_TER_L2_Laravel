@extends('template')

@section('content')
    <h1>Créer une nouvelle conversation</h1>
    
    <form action="{{ route('conversation.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nom_conv">Nom de la conversation</label>
            <input type="text" id="nom_conv" name="nom_conv" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Créer</button>
    </form>
@endsection
