<?php

namespace App\Http\Controllers;

use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use App\Events\messageSent;
use App\Models\conversation;
use App\Models\message;
use App\Models\User;

class MessageController extends Controller
{
    public function store(Request $request){
        $request->validate([
            "text" => "required",
            "conversation_id" => "required|exists:conversations,id",
            "space_id" => "nullable|exists:spaces,id",
            "type" => "nullable|string",
        ]);
        
        $message = message::Create([
            "user_id" => $request->user()->id,
            "conversation_id" => $request->conversation_id,
            "text" => $request->text,
            "space_id" => $request->space_id,
            "type" => $request->type
        ]);
        $message->save();
        broadcast(new messageSent($message))->toOthers();

        return response()->json([
            "status" => "success",
            "message" => $message,
        ]);
    }
}
