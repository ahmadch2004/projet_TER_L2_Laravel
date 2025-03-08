@extends('template')


@section('title', 'Gestion des Collections')


@section('content')
    <div class="user-management">
        <h1>Liste des Collections</h1>


        @if(request()->get('filter') === 'public' && !auth()->user()->hasRole('expert'))
            <a href="{{ route('collection.index') }}" class="btn btn-primary">Voir mes collections</a>
        @elseif(!auth()->user()->hasRole('expert'))
            <a href="{{ route('collection.index', ['filter' => 'public']) }}" class="btn btn-primary">Voir toutes les collections publiques</a>
        @endif


        <div class="collections-container">
            <!-- Bouton pour créer une nouvelle collection -->
            @if(request()->get('filter') !== 'public')
                <div class="collection-box add-collection" id="showForm">
                    <i class="fas fa-plus"></i>
                    <p>Nouvelle collection</p>
                </div>
            @endif


            <!-- Liste des collections -->
            @foreach($collectionList as $collection)
                @if($collection->visibilite || $collection->user_id == auth()->id())
                    <div class="collection-box" style="position: relative;">
                        <div onclick="window.location='{{ route('collection.objet.index', $collection->id) }}';" style="cursor: pointer;">
                            <i class="fas fa-folder"></i>
                            <p>{{ $collection->nom_collection }}</p>
                        </div>


                        <!-- Menu ⋮ -->
                        @if(auth()->id() === $collection->user_id)
                            <div class="menu-container">
                                <button class="menu-button">⋮</button>
                                <div class="menu-content">
                                    <form action="{{ route('collection.updateVisibility', $collection->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-dropdown">
                                            {{ $collection->visibilite ? 'Rendre Privée' : 'Rendre Publique' }}
                                        </button>
                                    </form>


                                    <button class="open-modal" data-target="edit-{{ $collection->id }}">Modifier</button>


                                    <form action="{{ route('collection.destroy', $collection->id) }}" method="POST" onsubmit="return confirm('Supprimer cette collection ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>




                    <div class="popup-overlay" id="edit-{{ $collection->id }}" style="display: none;">
                        <div class="popup">
                            <h2 class="popup-title">Modifier la collection</h2>
                            <x-collection_form :user="auth()->user()" :collection="$collection" :action="route('collection.update', $collection->id)" :method="'PUT'" :return="route('collection.index')"/>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>


    <div class="popup-overlay" id="collectionForm" style="display: none;">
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
            console.log("JavaScript chargé !");


            // Gestion du menu ⋮ des collections
            document.querySelectorAll(".menu-button").forEach(button => {
                button.addEventListener("click", function(event) {
                    event.stopPropagation();
                    let menu = this.nextElementSibling;
                    menu.classList.toggle("show");
                });
            });


            // Fermer le menu si on clique ailleurs
            document.addEventListener("click", function() {
                document.querySelectorAll(".menu-content").forEach(menu => {
                    menu.classList.remove("show");
                });
            });


            // Gestion du formulaire pop-up (Création)
            const showFormBtn = document.getElementById("showForm");
            const hideFormBtn = document.getElementById("hideForm");
            const formPopup = document.getElementById("collectionForm");


            if (showFormBtn && hideFormBtn && formPopup) {
                showFormBtn.addEventListener("click", function() {
                    formPopup.style.display = "flex";
                });


                hideFormBtn.addEventListener("click", function() {
                    formPopup.style.display = "none";
                });
            }


            // Gestion des pop-ups de modification
            document.querySelectorAll(".open-modal").forEach(button => {
                button.addEventListener("click", function() {
                    let targetId = this.getAttribute("data-target");
                    document.getElementById(targetId).style.display = "flex";
                });
            });


            document.querySelectorAll(".close-modal").forEach(button => {
                button.addEventListener("click", function() {
                    this.closest(".popup-overlay").style.display = "none";
                });
            });
        });
    </script>
@endsection

