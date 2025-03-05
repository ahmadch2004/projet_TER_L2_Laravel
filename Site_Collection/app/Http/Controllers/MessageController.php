<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Http\Requests\MessageRequest;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Conversation $conversation)
    {
        $messageList = Message::where('conversation_id', $conversation->id)->get();
        return view('messages.list_msg', ['messageList' => $messageList, 'conversation' => $conversation]);
    }
        
    /**
     * Show the form for creating a new resource.
     */
    public function create(Conversation $conversation)
    {
        return view('messages.create', ['conversation' => $conversation]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MessageRequest $request, Conversation $conversation)
{
    die('store() est bien appelé');
    dd($request->all());
    Message::create($request->validated());
    return redirect()->route('conversation.message.index', ['conversation' => $conversation]);
}


    /**
     * Display the specified resource.
     */
    public function show(Conversation $conversation, Message $message)
    {
        $message = Message::findOrFail($message);
        return view('messages.show', ['messages' => $messages]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Conversation $conversation, Message $message)
    {
        $message = Message::findOrFail($message);
        return view('messages.edit', ['messages' => $messages, 'conversation' => $conversation]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, conversation $conversation, Message $message)
    {
        $request->validate([ // MODIFIER 
            'message' => 'required|string',
        ]);

        $message = Message::findOrFail($message);
        $message->update([
            'message' => $request->message,
        ]);

        return redirect()->route('messages.index', $conversation);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Conversation $conversation, Message $message)
    {
        $message = Message::findOrFail($message);
        $message->delete();

        return redirect()->route('messages.index', $conversation);
    }

    public function markAsRead(Message $message)
    {
        $message = Message::findOrFail($message);
        $message->update(['lu' => true]);

        return back();
    }
}
