<?php

namespace App\Http\Controllers;

use App\Http\Requests\ObjetRequest;
use Illuminate\Http\Request;
use App\Models\Collection;
use App\Models\Objet;




class ObjetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Collection $collection)
    {
       $objetList = Objet::where('collection_id', $collection->id)->orderBy('nom_objet', 'asc')->get();
       return view('objets.list_objet',['objetList' => $objetList,'collection' => $collection]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Collection $collection)
    {
        return view('objets.create', ['collection' => $collection,]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ObjetRequest $request, Collection $collection)
    {
        $validatedData = $request->validated();

    // Récupère l'image téléchargée
        $image = $request->file('image');
        $filename = uniqid() . '.' . $image->getClientOriginalExtension();

    // Stocker l'image dans le répertoire privé
        $path = $image->storeAs('images', $filename, 'private');

    // Enregistrer les informations de l'image et de l'objet
        $validatedData['image'] = $path;
        $validatedData['collection_id'] = $collection->id;
        $validatedData['visibilite'] = $request->has('visibilite');

        Objet::create($validatedData);

        return redirect()->route('collection.objet.index', $collection)->with('success', 'Objet ajouté avec succès.');
    }


    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function showImage($filename)
    {
        // Vérifier si le fichier existe dans le répertoire privé
        $imagePath = storage_path('app/private/images/' . $filename);
    
        // Retourner l'image via une réponse HTTP
        return response()->file($imagePath);
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Update the visibility of an object.
     */
    public function updateVisibility(Objet $objet)
    {
        if (auth()->id() !== $objet->collection->user_id) {
            abort(403);
        }

        $objet->is_public = !$objet->is_public;
        $objet->save();

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
