<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ConversationRequest;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
    
        $conversationList = $user->conversations()->get();
        return view('conversations.list_conv', compact('conversationList'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userList = User::where('id', '!=', auth()->id())->orderBy('name', 'asc')->get();
        return view('conversations.create', ['userList' => $userList]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ConversationRequest $request)
    {
        $conversation = Conversation::create($request->validated());
        $conversation->participants()->attach([auth()->id(), $request->user_id]);
        return redirect()->route('conversation.index');
    }



    /**
     * Display the specified resource.
     */
    public function show(Conversation  $Conversation)
    {
        $conversation = Conversation::findOrFail($id);
        return view('conversations.show', ['conversation' => $conversation]);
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
