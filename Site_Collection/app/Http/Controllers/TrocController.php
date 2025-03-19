<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrocRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Troc;
use App\Models\Objet;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class TrocController extends Controller
{
    /**
     * Afficher le formulaire pour proposer un échange.
     */
    public function create(Conversation $conversation)
{
    // Vérifier les participants
    $proposeur = $conversation->participants->first();
    $receveur = $conversation->participants->last();


    // Vérifier si les collections existent
    $collectionsProposeur = $proposeur->collections;
    $collectionsReceveur = $receveur->collections;

    // Vérifier si les collections existent

    return view('trocs.create', [
        'conversation' => $conversation,
        'collectionsProposeur' => $collectionsProposeur,
        'collectionsReceveur' => $collectionsReceveur
    ]);
}

    

    /**
     * Proposer un échange entre utilisateurs.
     */
    public function store(TrocRequest $request, Conversation $conversation)
    {
        // Créer un nouvel échange
        $troc = Troc::create([
            'proposeur_id' => auth()->id(),
            'receveur_id' => $request->receveur_id,
            'statut' => 'en attente',
            'troc_date' => now(),
        ]);

        // Récupérer les objets proposés par l'utilisateur A
        $objetsPropose = Objet::whereIn('id', $request->objets_a_proposer)->get();

        // Mettre à jour la collection des objets proposés par l'utilisateur A
        foreach ($objetsPropose as $objet) {
            $objet->update([
                'collection_id' => $request->collection_id_receveur, // Mettre les objets dans la collection du receveur
            ]);
        }

        // Récupérer les objets proposés par l'utilisateur B
        $objetsReceveur = Objet::whereIn('id', $request->objets_receveur)->get();

        // Mettre à jour la collection des objets proposés par l'utilisateur B
        foreach ($objetsReceveur as $objet) {
            $objet->update([
                'collection_id' => $request->collection_id_proposeur, // Mettre les objets dans la collection du proposeur
            ]);
        }

        // Redirection après l'échange
        return redirect()->route('conversation.show', $request->conversation_id)
                         ->with('message', 'L\'échange a été proposé.');
    }
}
