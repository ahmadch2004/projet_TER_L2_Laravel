<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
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

        $image = $request->file('image');
        $filename = uniqid() . '.' . $image->getClientOriginalExtension();
        $path = $image->storeAs('images', $filename, 'private');
        $validatedData['image'] = $path;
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
        $imagePath = storage_path('app/private/images/' . $filename);
    
        return response()->file($imagePath);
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
        $request->validated();
        $objet->update($request->except('image'));
        return redirect()->route('collection.objet.index', $collection->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Collection $collection, Objet $objet)
    {
        $imagePath = storage_path('app/private/' . $objet->image);
        
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    $objet->delete();

    return redirect()->route('collection.objet.index', $collection->id);
}

    
}
