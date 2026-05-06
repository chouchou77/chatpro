<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConversationSupervisors;
use App\Models\conversationmembers;
use App\Models\demandCreateSpace;
use App\Models\conversation;
use App\Models\space;
use App\Models\User;

class SpaceController extends Controller
{
    public function index(Request $request, $conversation_id, $id){
        if(conversationmembers::where("conversation_id", $conversation_id)->where("user_id", $request->user()->id)->exists()) {
            $space = space::where("id", $id)->first();
            return response()->json([
                "message" => "space fetched successfully",
                "space" => $space
            ], 200);
        }
        return response()->json([
            "message" => "you are not a member of this conversation",
        ], 403);
    }
    public function show(Request $request, $id) {
        if(conversationmembers::where("conversation_id", $id)->where("user_id", $request->user()->id)->exists()) {
            $spaces = space::where("conversation_id", $id)->get();
            return response()->json([
                "message" => "space fetched successfully",
                "spaces" => $spaces
            ], 200);
        }
        return response()->json([
            "message" => "you are not a member of this conversation",
        ], 403);
    }
    public function store(Request $request){
        if (ConversationSupervisors::where("conversation_id", $request->conversation_id)->where("user_id", $request->user()->id)->exists()) {
            $space = space::where("conversation_id", $request->conversation_id)->where("name", $request->name)->first();
            if ($space) {
                return response()->json([
                    "message" => "space name already exists",
                ], 400);
            }
            $space = space::create([
                "conversation_id" => $request->conversation_id,
                "name" => $request->name,
            ]);
            $space->save();
            return response()->json([
                "message" => "space created successfully",
                "space" => $space
            ], 200);
        }
        return response()->json([
            "message" => "you are not a supervisor of this conversation",
        ], 403);
    }
    public function demand(Request $request){
        if(conversationmembers::where("conversation_id", $request->conversation_id)->where("user_id", $request->user()->id)->exists()) {
            $space = space::where("conversation_id", $request->conversation_id)->where("name", $request->name)->first();
            if ($space) {
                return response()->json([
                    "message" => "space name already exists",
                ], 400);
            }
            $demand = demandCreateSpace::create([
                "conversation_id" => $request->conversation_id,
                "user_id" => $request->user()->id,
                "description" => $request->description,
                "name" => $request->name,
            ]);
            $demand->save();
            return response()->json([
                "message" => "space demand created successfully",
                "demand" => $demand
            ], 200);
        }
    }
}
