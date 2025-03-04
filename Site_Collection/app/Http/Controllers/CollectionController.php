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
    public function index($filter = null)
{
    // Si le filtre est "public", on récupère uniquement les collections publiques
    if ($filter == 'public') {
        $collectionList = Collection::where('visibilite', true)->orderby('nom_collection', 'asc')->get();

        return view('admin.index');
    } else {
        $collectionList = Collection::orderby('nom_collection', 'asc')->get();

        return view('collections.list', ['collectionList' => $collectionList]);
    }
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->id();
        return view('collections.create',['user' => $user,]);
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CollectionRequest $request, string $id)
    {
        $request->validated();
        return redirect()->route('collections.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
