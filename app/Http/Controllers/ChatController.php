<?php

namespace App\Http\Controllers;

use App\Events\chat;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use id;

class ChatController extends Controller
{
    //
    public function index()
    {
        
        return view("welcome");
    }


    public function broadCastChat()
    {
        event(new chat('osama', 'this is message using controller'));
        return response()->json([
            'msg' => 'event has been fired.'
        ]);
    }




    public function chat()
    {
         $messages = Message::orderBy('created_at', 'asc')->get();

        return view('chat.chat-window', compact('messages'));
    }
    // public function chatStore(Request $request)
    // {
    //     $request->validate([
    //         'message' => 'required'
    //     ]);

    //     $user=Auth::user();

    //     event(new chat($user->name, $request->message));
    //     return response()->json([$request->all()]);
    // }

    // show chats
   


    public function chatStore(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => 2, // or dynamic
            'message' => $request->message,
        ]);

        $user = Auth::user();

        // Now send all necessary data to event
        event(new chat($user->id, $user->name, $request->message));


        return response()->json(['status' => 'success']);
    }
}
