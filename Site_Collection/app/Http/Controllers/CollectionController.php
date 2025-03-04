<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CollectionRequest;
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
            $collectionList = Collection::where('visibilite', true)->orderby('nom_collection', 'asc')->get();
        } else {
            $collectionList = Collection::where('user_id', auth()->id())->orderby('nom_collection', 'asc')->get();
        }

        return view('collections.list', ['collectionList' => $collectionList]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->id();
        return view('collections.create',['user' => $user,'collection' => $collection]);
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
        $user = auth()->id();
		return view('collections.edit', ['collection' => $collection, 'user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CollectionRequest $request, Collection $collection)
    {
        $request->validated();
        $collection->update($request->input());
        return redirect()->route('collection.index');
    }

    /**
     * Update the visibility of an object.
     */
    public function updateVisibility(Collection $collection)
    {
        if (auth()->id() !== $collection->user_id) {
            abort(403);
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

}
