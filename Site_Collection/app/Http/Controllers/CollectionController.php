<?php

namespace App\Http\Controllers;

use App\Http\Requests\CollectionRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use App\Models\Collection;
use App\Models\User;

class CollectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Collection $collection)
{
    $All_Objets_auth = $collection->objets->every(function ($objet) {
        return $objet->statut_auth == 1;
    });

    // Si la collection est visible et tous les objets sont authentifiés, et que l'utilisateur a le rôle 'expert', ne pas afficher la collection
    if ($collection->visibilite && $All_Objets_auth && auth()->user()->hasRole('expert')) {
        return false;
    }

    // Récupérer la liste des objets de la collection, filtrer selon les conditions
    $objetList = Objet::where('collection_id', $collection->id)
                      ->when(auth()->user()->hasRole('expert'), function ($query) {
                          $query->where('statut_auth', '!=', 1);  // Exclure les objets avec statut_auth 1 si l'utilisateur est expert
                      })
                      ->orderBy('nom_objet', 'asc')
                      ->get();

    return view('objets.list_objet', ['objetList' => $objetList, 'collection' => $collection]);
}

    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->id();
        return view('collections.create',['user' => $user]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CollectionRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        Collection::create($data);

         return redirect()->route('collection.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Collection $collection)
    {
        return view('collections.show', ['collection' => $collection]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Collection $collection)
    {
        if (Gate::denies('propre_collection', $collection)) {
            return redirect()->route('home')->with('error', "Vous n'avez pas le droit de modifier cette collection.");
        }

        $user = auth()->id();
		return view('collections.edit', ['collection' => $collection, 'user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CollectionRequest $request, Collection $collection)
    {
        if (Gate::denies('propre_collection', $collection)) {
            return redirect()->route('home')->with('error', "Vous n'avez pas le droit de modifier cette collection.");
        }

        $collection->update($request->validated());
        return redirect()->route('collection.index');
    }

    /**
     * Update the visibility of an object.
     */
    public function updateVisibility(Collection $collection)
    {
        if (Gate::denies('propre_collection', $collection)) {
            return redirect()->route('home')->with('error', "Vous n'avez pas le droit de modifier la visibilité de cette collection.");
        }

        $collection->visibilite = !$collection->visibilite;
        $collection->save();

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Collection $collection)
    {
        if (Gate::denies('propre_collection', $collection)) {
            return redirect()->route('home')->with('error', "Vous n'avez pas le droit de supprimer cette collection.");
        }

        foreach ($collection->objets as $objet) {
            $imagePath = storage_path('app/private/' . $objet->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $collection->objets()->delete();
        $collection->delete();

        return redirect()->route('collection.index');
    }

    public function getUserCollections($id)
    {
        $user = User::with('collections')->find($id);

        if (!$user) {
            return response()->json([
                "success" => false,
                "message" => "Utilisateur non trouvé"
            ], 404);
        }

        return response()->json([
            "success" => true,
            "data" => $user->collections
        ]);
    }

}
