<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
	    $userList = User::orderBy('name', 'asc')->get();
        return view('admins.list', ['userList' => $userList]);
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
		return view('admins.show', ['admin' => $admin]);
	}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $admin)
	{
		if(Gate::denies('update', $admin)) {
          return redirect()->route('home')->with('error', "Vous n'avez pas le droit de modifier cet utilisateur.");
        }
		$roles = Role::all();
		return view('admins.edit', ['admin' => $admin, 'roles' => $roles]);
	}

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $admin)
    {
		if(Gate::denies('update', $admin)) {
          return redirect()->route('home')->with('error', "Vous n'avez pas le droit de modifier cet utilisateur.");
        }
		$request->validated();
		$admin->update($request->input());
        $admin->syncRoles([$request->role]);;

        // History::create([
            // 'user_id' => auth()->id(),
            // 'action' => "Modification d'un utilisateur",
            // 'details' => "Utilisateur : '{$admin->name}'.",
        // ]);
        
        return redirect()->route('admin.index', ['admin' => $admin]); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $admin)
    {
		if(Gate::denies('delete', $admin)) {
          return redirect()->route('home')->with('error', "Vous n'avez pas le droit de supprimer cet utilisateur.");
        }
        // History::create([
            // 'user_id' => auth()->id(),
            // 'action' => "Suppression d'un utilisateur",
            // 'details' => "Utilisateur : '{$admin->name}'.",
        // ]);

        $admin->delete();

        return redirect()->route('admin.index');
    }
}
