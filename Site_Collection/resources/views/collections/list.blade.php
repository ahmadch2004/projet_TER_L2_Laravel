@extends('template')


@section('title', 'Gestion des Collections')


@section('content')
    <div class="user-management">
        <h1 class="collections-title">Liste des Collections</h1>
        <a href="{{ route('home') }}" class="btn btn-secondary mb-3">Accueil</a>


        <div class="collections-container">
            <!-- Bouton pour afficher le pop-up -->
            <div class="collection-box add-collection" id="showForm">
                <i class="fas fa-plus"></i>
                <p>Nouvelle collection</p>
            </div>


            @foreach($collectionList as $collection)
                @if($collection->user_id == auth()->id())
                    <div class="collection-box" onclick="window.location='{{ route('collection.objet.index', $collection->id) }}';" style="cursor: pointer;">
                        <i class="fas fa-folder"></i>
                        <p>{{ $collection->nom_collection }}</p>
                    </div>
                @endif
            @endforeach
        </div>
    </div>


    <!-- FORMULAIRE POP-UP -->
    <div class="popup-overlay" id="collectionForm">
        <div class="popup">
            <h2 class="collection-create-title">Créer une nouvelle collection</h2>


            <x-collection_form :user="auth()->user()" :action="route('collection.store')" :return="route('collection.index')"/>


            <button type="button" class="collection-create-btn-secondary" id="hideForm">Annuler</button>
        </div>
    </div>


@endsection


@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const showFormBtn = document.getElementById("showForm");
            const hideFormBtn = document.getElementById("hideForm");
            const formPopup = document.getElementById("collectionForm");


            if (!showFormBtn || !hideFormBtn || !formPopup) {
                console.error("Un des éléments est introuvable !");
                return;
            }


            showFormBtn.addEventListener("click", function() {
                console.log("Bouton cliqué !");
                formPopup.style.display = "flex";
            });


            hideFormBtn.addEventListener("click", function() {
                console.log("Fermeture pop-up !");
                formPopup.style.display = "none";
            });
        });
    </script>
@endsection

