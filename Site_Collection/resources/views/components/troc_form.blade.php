<form action="{{ $action }}" method="POST" class="conversation-form">
    @csrf
    
    <!-- Collection du proposeur -->
    <label for="collection_id_proposeur">Collection du Proposeur</label>
    <select name="collection_id_proposeur" id="collection_id_proposeur">
        @foreach ($collectionsProposeur as $collection)
            <option value="{{ $collection->nom_collection }}">
                {{ $collection->nom_collection }}
            </option>
        @endforeach
    </select>

    <!-- Objets du proposeur -->
    <label for="objets_a_proposer">Objets à proposer</label>
    <select name="objets_a_proposer[]" id="objets_a_proposer" multiple>
        <!-- Les objets seront chargés ici -->
    </select>

    <!-- Collection du receveur -->
    <label for="collection_id_receveur">Collection du Receveur</label>
    <select name="collection_id_receveur" id="collection_id_receveur" onchange="loadObjetsReceveur(this.value)">
        @foreach ($collectionsReceveur as $collection)
            <option value="{{ $collection->nom_collection }}">
                {{ $collection->nom_collection }}
            </option>
        @endforeach
    </select>

    <!-- Objets du receveur -->
    <label for="objets_receveur">Objets du receveur</label>
    <select name="objets_receveur[]" id="objets_receveur" multiple>
        <!-- Les objets seront chargés ici -->
    </select>

    <button type="submit">Proposer l'échange</button>
</form>

<script>
    // Charger les objets de la collection du proposeur
    function loadObjetsProposeur(collectionId) {
        fetch(`/api/objets/${collectionId}`)
            .then(response => response.json())
            .then(data => {
                const objetsSelect = document.getElementById('objets_a_proposer');
                objetsSelect.innerHTML = ''; // Effacer les objets existants
                data.objets.forEach(objet => {
                    const option = document.createElement('option');
                    option.value = objet.id;
                    option.textContent = objet.nom_objet;
                    objetsSelect.appendChild(option);
                });
            });
    }

    // Charger les objets de la collection du receveur
    function loadObjetsReceveur(collectionId) {
        fetch(`/api/objets/${collectionId}`)
            .then(response => response.json())
            .then(data => {
                const objetsSelect = document.getElementById('objets_receveur');
                objetsSelect.innerHTML = ''; // Effacer les objets existants
                data.objets.forEach(objet => {
                    const option = document.createElement('option');
                    option.value = objet.id;
                    option.textContent = objet.nom_objet;
                    objetsSelect.appendChild(option);
                });
            });
    }
</script>
