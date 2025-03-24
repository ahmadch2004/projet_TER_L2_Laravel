<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrocRequest;
use App\Http\Requests\SelectRequest;
use App\Models\Troc;
use App\Models\Objet;
use App\Models\Message;
use App\Models\Conversation;
use App\Models\Collection;
use Illuminate\Http\Request;

class TrocController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Conversation $conversation)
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
            'proposeurId' => $proposeur->id,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TrocRequest $request, Conversation $conversation)
    {
        $validatedData = $request->validated();
        $validatedData['troc_date'] = now();

     
        $troc = Troc::create($validatedData);
        $troc->objets()->attach($validatedData['objets_proposeur']);
        $troc->objets()->attach($validatedData['objets_receveur']);
     
        Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => auth()->id(),
            'message' => "Un troc a été proposé ! <a href='".route('conversation.troc.show', ['conversation' => $conversation->id, 'troc' => $troc])."'>Cliquer ici pour voir la proposition</a>",
        ]);

        return redirect()->route('conversation.message.index', $conversation);
    }

    /**
     * Display the specified resource.
     */
    public function show(Conversation $conversation, Troc $troc)
    {
        $collectionProposeur = $troc->Proposeur->collections()->find($troc->collection_id_proposeur);
        $collectionReceveur = $troc->Receveur->collections()->find($troc->collection_id_receveur);

        return view('trocs.show', ['troc' => $troc, 'collectionProposeur' => $collectionProposeur,'conversation' => $conversation,
            'collectionReceveur' => $collectionReceveur,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Conversation $conversation,Troc $troc)
    {
        $receveurId = $troc->receveur_id;
        $proposeurId = $troc->proposeur_id;
        $collectionsProposeur = Collection::where('user_id', $proposeurId)->get();
        $collectionsReceveur = Collection::where('user_id', $receveurId)->get();

        return view('trocs.edit', ['conversation' => $conversation, 'troc' => $troc,
            'collectionsProposeur' => $collectionsProposeur,
            'collectionsReceveur' => $collectionsReceveur,
            'receveurId' => $receveurId,
            'proposeurId' => $proposeurId,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Conversation $conversation, Request $request, Troc $troc)
    {
        if ($request->action === 'accept') {
            $troc->statut = 'accepté';

            $collection_id_proposeur = $troc->collection_id_proposeur;
            $collection_id_receveur = $troc->collection_id_receveur;
            $objetsProposeur = $troc->objetsProposeur;
            $objetsReceveur = $troc->objetsReceveur; 
        
            foreach ($objetsProposeur as $objet) {
                $objet->collection_id = $collection_id_receveur;
                $objet->save();
            }
     
            foreach ($objetsReceveur as $objet) {
                $objet->collection_id = $collection_id_proposeur;
                $objet->save();
            }
        
        } elseif ($request->action === 'decline') {     
            $troc->statut = 'refusé';
        } else {

            $tempProposeurId = $troc->proposeur_id;
            $troc->proposeur_id = $troc->receveur_id;
            $troc->receveur_id = $tempProposeurId;
            $troc->objetsProposeur()->detach();
            $troc->objetsReceveur()->detach();
            $validatedData = $request->validate([
                'objets_proposeur' => 'required|array',
                'objets_receveur' => 'required|array',
                'collection_id_proposeur' => 'required',
                'collection_id_receveur' => 'required',
            ]);
            $troc->objetsProposeur()->attach($validatedData['objets_proposeur']);
            $troc->objetsReceveur()->attach($validatedData['objets_receveur']); 
            $troc->collection_id_proposeur =$validatedData['collection_id_proposeur']; 
            $troc->collection_id_receveur = $validatedData['collection_id_receveur']; 

        }

        $troc->save();
        $messageContent = '';

        if ($request->action === 'accept' || $request->action === 'decline') {
            $messageContent = "Le troc a été {$troc->statut}.";
        } else {
            $messageContent = " Une modification a été proposée ! <a href='".route('conversation.troc.show', ['conversation' => $conversation->id, 'troc' => $troc])."'>Cliquer ici pour voir les changements</a>";
        }

        Message::create([
            'conversation_id' => $conversation->id,
            'user_id' => auth()->id(),
            'message' => $messageContent,
        ]);

        return redirect()->route('conversation.message.index', $conversation);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function selectCollections(SelectRequest $request, Conversation $conversation, Troc $troc)
    {
        $validated = $request->validated();
        $proposeur = auth()->user();
        $receveur = $conversation->participants->where('id', '!=', $proposeur->id)->first();
        $objetsProposeur = Objet::where('collection_id', $validated['collection_id_proposeur'])->get();
        $objetsReceveur = Objet::where('collection_id', $validated['collection_id_receveur'])->get();

        return view('trocs.select_objects', [
            'conversation' => $conversation,
            'troc' => $troc,
            'objetsProposeur' => $objetsProposeur,
            'objetsReceveur' => $objetsReceveur,
            'collection_id_proposeur' => $validated['collection_id_proposeur'],
            'collection_id_receveur' => $validated['collection_id_receveur'],
            'receveurId' => $receveur->id,
            'proposeurId' => $proposeur->id,
        ]);
    }
}
