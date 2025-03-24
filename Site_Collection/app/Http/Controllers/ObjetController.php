<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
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
        $objetList = Objet::where('collection_id', $collection->id)->orderBy('nom_objet', 'asc')->get()
            ->filter(function ($objet) {
            if (auth()->user()->hasRole('expert') && $objet->statut_auth == 1) {
                return false;
            }
            return true;});

        return view('objets.list_objet', ['objetList' => $objetList, 'collection' => $collection]);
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

        $image = $request->file('image');
        $filename = uniqid() . '.' . $image->getClientOriginalExtension();
        $validatedData['image'] = $image->storeAs('images', $filename, 'private');
        $validatedData['collection_id'] = $collection->id;
        $validatedData['visibilite'] = $request->has('visibilite');

        Objet::create($validatedData);

        return redirect()->route('collection.objet.index', $collection->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Collection $collection, Objet $objet)
    {
        return view('objets.show', ['collection' => $collection, 'objet' => $objet]);
    }

    public function showImage($filename)
    {    
        return response()->file(storage_path('app/private/images/' . $filename));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Collection $collection, Objet $objet)
    {
        return view('objets.edit', ['collection' => $collection, 'objet' => $objet]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ObjetRequest $request, Collection $collection, Objet $objet)
    {
        if (auth()->user()->can('valid objet')) {
            $objet->statut_auth = 1;
            $objet->save();
        }

        $objet->update($request->except('image'));
        return redirect()->route('collection.objet.index', $collection->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Collection $collection, Objet $objet)
    {        
        if (file_exists($imagePath = storage_path('app/private/' . $objet->image))) {
            unlink($imagePath);
        }
    $objet->delete();

    return redirect()->route('collection.objet.index', $collection->id);
    }


    /**
     * Expert can authenticate an object.
     */
    public function authentifier(Collection $collection, Objet $objet)
    {
        if(Gate::denies('authentifier_objet', $objet)) {
            return redirect()->route('home')->with('error', "Vous n'avez pas le droit d'authentifier cette objet.");
        }
        $objet->statut_auth = 1;
        $objet->save();

        return redirect()->route('collection.objet.index', $collection->id);
    }
    
    public function createFromApi(Request $request, int $id)
    {
        $validatedData = $request->validate([
            'nom_objet' => 'required|string|max:255',
            'description_objet' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        $collection = Collection::findOrFail($id);
        $validatedData['collection_id'] = $collection->id;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = uniqid() . '.' . $image->getClientOriginalExtension();
            $validatedData['image'] = $image->storeAs('images', $filename, 'private');
        }

        $objet = Objet::create($validatedData);

        return response()->json([
            'message' => 'Objet créé avec succès',
            'objet' => $objet
        ], 201);
    }
    
    public function destroyFromApp(int $id)
    {
        $objet = Objet::find($id);

        if($objet){
            return response()->json([
                'message' => 'Objet non trouvé'
            ], 404);
        }

        if($objet->image && Storage::disk('private')->exists($objets->image)){
            Storage::disk('private')->delete($objet->image);
        }
        $objet->collection_id = null;

        $objet->delete();

        return response()->json([
            'message' => 'Objet supprimé avec succès'
        ], 200);
    }

}
