<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
	    $listUser = User::orderBy('name', 'asc')->get();        
        return view('admin.list', ['listUser' => $listUser]);
	}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $admin)
	{
		return view('admin.show', ['admin' => $admin]);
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
    public function destroy(User $admin)
    {
        // History::create([
            // 'user_id' => auth()->id(),
            // 'action' => "Suppression d'un utilisateur",
            // 'details' => "Utilisateur : '{$admin->name}'.",
        // ]);

        $admin->delete();

        return redirect()->route('admin.index');
    }
}
