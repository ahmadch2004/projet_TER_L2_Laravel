@extends('template')

@section('title', "Objets de : " . $collection->nom_collection)

@section('content')
    <h1 class="collection-title">Titre de la collection : {{ $collection->nom_collection }}</h1>
    <div class="objet-container">
        @foreach($objetList as $objet)
            <a class="open-modal" data-target="show-{{ $objet->id }}">
                <div class="polaroid" style="position: relative;">
                    @if(auth()->id() === $collection->user_id || auth()->user()->hasRole('expert'))
                        <div class="menu-container">
                            <button class="menu-button">⋮</button>
                            <div class="menu-content">
                                <button class="open-modal" data-target="edit-{{ $objet->id }}">Éditer</button>
                                @can('valid objet')
                                    <form action="{{ route('collection.objet.authentifier', [$collection->id, $objet->id]) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="open-modal">Authentifier</button>
                                    </form>
                                @endcan
                                <form action="{{ route('collection.objet.destroy', [$collection->id, $objet->id]) }}" method="POST" onsubmit="return confirm('Supprimer cet objet ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    @endif


                    <img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}" alt="{{ $objet->nom_objet }}" class="objet-image">
                    <div class="polaroid-caption">
                        <p>{{ $objet->nom_objet }}</p>
                        <p class="objet-description">{{ $objet->description_objet }}</p>
                    </div>
                </div>
            </a>


            <div class="popup-overlay" id="show-{{ $objet->id }}">
                <div class="popup">
                    <h2 class="popup-title">Détails de l'objet</h2>

                    <div class="popup-content">
                        <div class="popup-text">
                            <p><strong>Nom :</strong> {{ $objet->nom_objet }}</p>
                            <p><strong>Description :</strong> {{ $objet->description_objet }}</p>
                            <p><strong>
                                    @if($objet->statut_auth == 1)
                                        Authentifié
                                    @else
                                        Non authentifié
                                    @endif
                                </strong></p>
                            <p><strong>Propriétaire : </strong>{{$collection->utilisateur->name}}</p>
                        </div>

                        <div class="popup-image-container">
                            <img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}" alt="{{ $objet->nom_objet }}" class="popup-image">
                        </div>
                    </div>

                    <button type="button" class="btn btn-danger close-modal">Fermer</button>
                    @if(auth()->id() != $collection->user_id)
                    <form action="{{ route('conversation.store') }}" method="POST">
                        @csrf
                        <input type="hidden" id="user_id" name="user_id" value="{{ $collection->user_id }}">
                        <input type="hidden" id="nom_conv" name="nom_conv" value="information sur {{$objet->nom_objet }}">
                        <button type="submit" class="btn btn-primary">Contacter</button>
                    </form>
                    @endif
                </div>
            </div>


            <div class="popup-overlay" id="edit-{{ $objet->id }}">
                <div class="popup">
                    <h2 class="popup-title">Modifier l'objet</h2>
                    <x-objet_form :collection="$collection" :action="route('collection.objet.update', [$collection->id, $objet->id])" :return="url('collection.objet')" :objet="$objet" />

                </div>
            </div>


        @endforeach
    </div>


    <div class="collection-actions">
        @if(auth()->id() === $collection->user_id)
            <a href="{{ route('collection.index') }}" class="btn btn-secondary">Retour aux collections</a>
            <a href="{{ route('collection.objet.create', ['collection' => $collection->id]) }}" class="btn btn-success">Ajouter un Objet</a>
        @else
            <a href="{{ route('collection.index', ['filter' => 'public']) }}" class="btn btn-secondary">Retour aux collections public</a>
        @endif
    </div>
@endsection

