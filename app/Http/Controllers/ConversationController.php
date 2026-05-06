<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\conversationmembers;
use App\Models\conversation;
use App\Models\User;
use App\Models\message;

class ConversationController extends Controller
{
    public function show(Request $request){
        $user = $request->user();
        $conversations = conversationmembers::where("user_id", $user->id)->with("conversation")->get();
        return response()->json([
            "message" => "success",
            "conversations" => $conversations
        ]);
    }
    public function chat(Request $request,$id){
        $user = $request->user();
        $conversation_id = conversation::where("id", $id)->first();
        if (!$conversation_id) {
            return response()->json([
                "message" => "Conversation not found"
            ]);
        }
        $messages = message::where("conversation_id", $conversation_id->id)->get();
        return response()->json([
            "message" => "success",
            "messages" => $messages
        ]);
    }
}
