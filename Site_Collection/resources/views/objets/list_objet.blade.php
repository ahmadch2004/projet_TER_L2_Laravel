@extends('template')


@section('title', "Objets de : " . $collection->nom_collection)


@section('content')
    <h1 class="collection-title">Titre de la collection : {{ $collection->nom_collection }}</h1>


    @if(auth()->id() === $collection->user_id)
        <form action="{{ route('collection.updateVisibility', $collection->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-primary">
                {{ $collection->visibilite ? 'Rendre Privée' : 'Rendre Publique' }}
            </button>
        </form>
        <a href="{{ route('collection.edit', $collection->id) }}" class="btn btn-primary">Edit</a>
        <form action="{{ route('collection.destroy', $collection->id) }}" method="POST" onsubmit="return confirm('Supprimer cet collection ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-primary">Supprimer</button>
        </form>
    @endif


    <div class="objet-container">
        @foreach($objetList as $objet)
            <div class="polaroid" style="position: relative;">
                @if(auth()->id() === $collection->user_id)
                    <div class="menu-container">
                        <button class="menu-button">⋮</button>
                        <div class="menu-content">
                            <button class="open-modal" data-target="show-{{ $objet->id }}">Voir</button>
                            <button class="open-modal" data-target="edit-{{ $objet->id }}">Éditer</button>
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


            <div class="popup-overlay" id="show-{{ $objet->id }}">
                <div class="popup">
                    <h2 class="popup-title">Détails de l'objet</h2>


                    <div class="popup-content">
                        <div class="popup-text">
                            <p><strong>Nom :</strong> {{ $objet->nom_objet }}</p>
                            <p><strong>Description :</strong> {{ $objet->description_objet }}</p>
                        </div>


                        <div class="popup-image-container">
                            <img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}" alt="{{ $objet->nom_objet }}" class="popup-image">
                        </div>
                    </div>


                    <button type="button" class="btn btn-danger close-modal">Fermer</button>
                </div>
            </div>


            <div class="popup-overlay" id="edit-{{ $objet->id }}">
                <div class="popup">
                    <h2 class="popup-title">Modifier l'objet</h2>


                    <form action="{{ route('collection.objet.update', [$collection->id, $objet->id]) }}" method="POST">
                        @csrf
                        @method('PUT')


                        <div class="form-group">
                            <label class="form-label">Nom :</label>
                            <input type="text" name="nom_objet" value="{{ $objet->nom_objet }}" class="form-control">
                        </div>


                        <div class="form-group">
                            <label class="form-label">Description :</label>
                            <textarea name="description_objet" class="form-control">{{ $objet->description_objet }}</textarea>
                        </div>


                        <div class="popup-buttons">
                            <button type="submit" class="btn btn-success">Enregistrer</button>
                            <button type="button" class="btn btn-danger close-modal">Annuler</button>
                        </div>
                    </form>
                </div>
            </div>




        @endforeach
    </div>


    <div class="collection-actions">
        <a href="{{ route('collection.index') }}" class="btn btn-secondary">Retour aux collections</a>
        <a href="{{ route('collection.objet.create', ['collection' => $collection->id]) }}" class="btn btn-success">Ajouter un Objet</a>
    </div>
@endsection

<script>
    document.addEventListener("DOMContentLoaded", function() {
        console.log("JavaScript chargé !");

        document.querySelectorAll(".menu-button").forEach(button => {
            button.addEventListener("click", function(event) {
                event.stopPropagation();
                let menu = this.nextElementSibling;
                menu.classList.toggle("show");
            });
        });

        document.addEventListener("click", function(event) {
            document.querySelectorAll(".menu-content").forEach(menu => {
                menu.classList.remove("show");
            });
        });

        document.querySelectorAll(".open-modal").forEach(button => {
            button.addEventListener("click", function(event) {
                event.stopPropagation();
                let modalId = this.getAttribute("data-target");
                console.log("Clic détecté sur :", modalId);
                let modal = document.getElementById(modalId);


                if (modal) {
                    modal.style.display = "flex";
                } else {
                    console.error("Erreur : Pop-up non trouvé !", modalId);
                }
            });
        });


        document.querySelectorAll(".close-modal").forEach(button => {
            button.addEventListener("click", function() {
                let modal = this.closest(".popup-overlay");
                if (modal) {
                    modal.style.display = "none";
                }
            });
        });
    });
</script>

