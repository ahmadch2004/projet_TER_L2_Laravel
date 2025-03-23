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
    public function index(Request $request)
    {
        if ($request->get('filter') === 'public') {
            if (auth()->user()->hasRole('expert')) {
                $collectionList = Collection::where('visibilite', true)
                    ->where('user_id', '!=', auth()->id())
                    ->orderBy('nom_collection', 'asc')
                    ->get();  // Voir toutes les collections publiques non authentifiées sauf celles de l'expert    
            } else {
                $collectionList = Collection::where('visibilite', true)
                    ->orderBy('nom_collection', 'asc')
                    ->get();  // Voir toutes les collections publiques (collectionneur/admin)
            }
        } else {
            $collectionList = Collection::where('user_id', auth()->id())
                ->orderBy('nom_collection', 'asc')
                ->get();  // Voir ses propres collections
        }
    
        return view('collections.list', ['collectionList' => $collectionList]);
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

    public function getUserCollections(int $id)
    {
        $user = User::findOrFail($id);
    
        if ($user->collections->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Aucune collection trouvée pour cet utilisateur',
            ], 404);
        }
    
        $collections = $user->collections->map(function ($collection) {
            return [
                'id' => $collection->id,
                'nom_collection' => $collection->nom_collection,
                'objets' => $collection->objets->map(function ($objet) {
                    return [
                        'id' => $objet->id,
                        'nom_objet' => $objet->nom_objet,
                        'description_objet' => $objet->description_objet,
                        'image_base64' => $this->getBase64Image($objet->image)
                    ];
                })
            ];
        });
    
        return response()->json([
            'status' => 'success',
            'message' => 'Collections récupérées avec succès.',
            'data' => $collections,
        ], 200);
    }
    
    private function getBase64Image($imagePath)
    {
        if (!$imagePath) {
            return null;
        }
    
        $fullPath = storage_path('app/private/' . $imagePath);
    
        if (!file_exists($fullPath) || !is_readable($fullPath)) {
            return null;
        }
    
        $imageData = file_get_contents($fullPath);
        $mimeType = mime_content_type($fullPath);
    
        return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
    }
    public function createFromApp(Request $request, int $id)
    {
        // Vérifier si l'utilisateur existe
        $user = User::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'prive' => 'required|boolean',
        ]);

        // Création de la collection
        $collection = Collection::create([
            'user_id' => $id,
            'nom_collection' => $request->nom,
            'visibilite' => !$request->prive, // true si public, false si privé
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Collection créée avec succès',
            'data' => $collection
        ], 201);
    }
    public function destroyFromApp($id)
    {
        $collection = Collection::find($id);

        if (!$collection) {
            return response()->json(['message' => 'Collection non trouvée'], 404);
        }

        if (Gate::denies('propre_collection', $collection)) {
            return response()->json(['error' => "Vous n'avez pas le droit de supprimer cette collection."], 403);
        }

        foreach ($collection->objets as $objet) {
            $imagePath = storage_path('app/private/' . $objet->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $collection->objets()->delete();
        $collection->delete();

        return response()->json(['message' => 'Collection supprimée avec succès'], 200);
    }

}
