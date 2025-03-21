<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrocRequest;
use App\Models\Troc;
use App\Models\Objet;
use App\Models\Conversation;
use App\Models\Collection;
use Illuminate\Http\Request;

class TrocController extends Controller
{
    /**
     * Afficher le formulaire pour proposer un échange (Sélection des collections).
     */
    public function create(Request $request, Conversation $conversation)
    {
        $proposeur = auth()->user();
        $receveur = $conversation->participants->where('id', '!=', $proposeur->id)->first();
        $collectionsProposeur = Collection::where('user_id', $proposeur->id)->get();
        $collectionsReceveur = Collection::where('user_id', $receveur->id)->get();

        return view('trocs.create', [
            'conversation' => $conversation,
            'collectionsProposeur' => $collectionsProposeur,
            'collectionsReceveur' => $collectionsReceveur,
            'receveurId' => $receveur->id,
        ]);
    }

    /**
     * Valider la sélection des collections et afficher le formulaire pour choisir les objets.
     */
    public function selectCollections(Request $request, Conversation $conversation)
    {
        $validated = $request->validate([
            'collection_id_proposeur' => 'required|exists:collections,id',
            'collection_id_receveur' => 'required|exists:collections,id',
            'conversation_id' => 'required|exists:conversations,id',
        ]);
    
        $proposeur = auth()->user();
        $receveur = $conversation->participants->where('id', '!=', $proposeur->id)->first();
    
        $objetsProposeur = Objet::where('collection_id', $validated['collection_id_proposeur'])->get();
        $objetsReceveur = Objet::where('collection_id', $validated['collection_id_receveur'])->get();

        return view('trocs.select_objects', [
            'conversation' => $conversation,
            'objetsProposeur' => $objetsProposeur,
            'objetsReceveur' => $objetsReceveur,
            'collection_id_proposeur' => $validated['collection_id_proposeur'],
            'collection_id_receveur' => $validated['collection_id_receveur'],
            'receveurId' => $receveur->id,
        ]);
        
    }
    


    /**
     * Proposer un échange entre utilisateurs.
     */
    public function store(TrocRequest $request, Conversation $conversation)
    {
        $validatedData = $request->validated();
        $validatedData['troc_date'] = now();
     
        $troc = Troc::create($validatedData);
     
        $objetsProposeur = $request->objets_proposeur;
        $objetsReceveur = $request->objets_receveur;
        $collection_id_proposeur = $request->collection_id_proposeur;
        $collection_id_receveur = $request->collection_id_receveur;
     
        foreach ($objetsProposeur as $objetId) {
            $objet = Objet::find($objetId);
            if ($objet) {
                $objet->collection_id = $collection_id_receveur;
                $objet->save();
            }
        }
     
        foreach ($objetsReceveur as $objetId) {
            $objet = Objet::find($objetId);
            if ($objet) {
                $objet->collection_id = $collection_id_proposeur;
                $objet->save();
            }
        }

        return redirect()->route('conversation.message.index', $conversation);
    }

}
