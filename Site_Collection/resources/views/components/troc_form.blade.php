@props([
    'action',
    'troc' => null,
    'receveurId',
    'proposeurId',
    'conversation',
    'objetsProposeur' => [],
    'objetsReceveur' => [],
    'collection_id_proposeur' => null,
    'collection_id_receveur' => null,
])

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $action }}" method="POST" class="troc-form">
    @csrf
    @method(isset($troc) ? 'PATCH' : 'POST')

    <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
    <input type="hidden" name="proposeur_id" value="{{ $proposeurId }}">
    <input type="hidden" name="receveur_id" value="{{ $receveurId }}">
    <input type="hidden" name="collection_id_proposeur" value="{{ $collection_id_proposeur }}">
    <input type="hidden" name="collection_id_receveur" value="{{ $collection_id_receveur }}">

    @php
        $proposeur = App\Models\User::find($proposeurId);
        $receveur = App\Models\User::find($receveurId);
        $collectionProposeur = App\Models\Collection::find($collection_id_proposeur);
        $collectionReceveur = App\Models\Collection::find($collection_id_receveur);
    @endphp

        <!-- TITRE CENTRÉ EN GROS -->
    <div class="text-center mb-4">
        <h2 style="font-size: 2rem; font-weight: bold;">🤝 Proposer un échange</h2>
    </div>

    <div class="troc-columns">
        <!-- Colonne Proposeur -->
        <div class="troc-column">
            <h3>📦 {{ $proposeur->name }} <small>{{ $collectionProposeur->nom_collection }}</small></h3>
            <div class="troc-object-list">
                @foreach ($objetsProposeur as $objet)
                    <label class="object-card">
                        <input type="checkbox" name="objets_proposeur[]" id="objets_proposeur" value="{{ $objet->id }}"
                            {{ isset($troc) && in_array($objet->id, $troc->objetsProposeur->pluck('id')->toArray()) ? 'checked' : '' }}>
                        <img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}" alt="{{ $objet->nom_objet }}">
                        <span>{{ $objet->nom_objet }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Colonne Receveur -->
        <div class="troc-column">
            <h3>🎁 {{ $receveur->name }} <small>{{ $collectionReceveur->nom_collection }}</small></h3>
            <div class="troc-object-list">
                @foreach ($objetsReceveur as $objet)
                    <label class="object-card">
                        <input type="checkbox" name="objets_receveur[]" id="objets_receveur" value="{{ $objet->id }}"
                            {{ isset($troc) && in_array($objet->id, $troc->objetsReceveur->pluck('id')->toArray()) ? 'checked' : '' }}>
                        <img src="{{ route('image.show', ['filename' => basename($objet->image)]) }}" alt="{{ $objet->nom_objet }}">
                        <span>{{ $objet->nom_objet }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <div class="troc-buttons">
        <button type="submit" class="btn btn-primary">✅ Proposer l’échange</button>
    </div>
</form>
