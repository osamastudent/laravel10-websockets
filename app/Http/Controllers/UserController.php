<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use App\Events\MessageEvent;
use App\Events\MessageEvent2;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function index()
    {
        $authId = auth()->id();
        $users = User::whereNotIn('id', [$authId])->get();


        // All messages where auth user is either sender or receiver
        // $messages = Message::where(function ($query) use ($authId) {
        //     $query->where('sender_id', $authId)
        //           ->orWhere('receiver_id', $authId);
        // })->orderBy('created_at', 'asc')->get();

        $sentMessages = Message::where('sender_id', $authId)->get();
        $receivedMessages = Message::where('receiver_id', $authId)->get();

        // Merge both collections
        $messages = $sentMessages->merge($receivedMessages)->sortBy('created_at');


        return view('users.index', compact('users', 'messages'));
    }




    // store message

    // public function storeMessage(Request $request)
    // {
    //     $request->validate([
    //         'message' => 'required|string',
    //     ]);

    //     $message = Message::create([
    //         'sender_id' => auth()->id(),
    //         'receiver_id' => $request->receiver_id,
    //         'message' => $request->message,
    //     ]);

    //     $user = Auth::user();

    //     // Now send all necessary data to event
    //     // Called like this:
    //     // Called like this:
    //     event(new MessageEvent($user->id, $request->receiver_id, $request->message));



    //     return response()->json(['status' => 'success']);
    // }


    public function storeMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $chat = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        $chat->load('sender');
        event(new MessageEvent2($chat));
        
        return response()->json([
            'success' => true,
            'data' => $chat
        ]);


    }
}
