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

    // Récupère l'image
    $image = $request->file('image');
    $filename = uniqid() . '.' . $image->getClientOriginalExtension();
    
    // Modifie ici le chemin de stockage
    $validatedData['image'] = $image->storeAs('images', $filename, 'public'); // Utilise 'public' comme disque
    $validatedData['collection_id'] = $collection->id;

    Objet::create($validatedData);

    return redirect()->route('objets.index', $collection)->with('success', 'Objet ajouté avec succès.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
