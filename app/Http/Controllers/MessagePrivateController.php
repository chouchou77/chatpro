<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConversationPrivate;
use App\Models\MessagePrivate;
use App\Models\ConversationMembersPrivate;
use Illuminate\Support\Facades\Auth;

class MessagePrivateController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $conversations = $user->privateConversations()->with(['users', 'messages' => function($query) {
            $query->latest()->first();
        }])->get();

        return response()->json($conversations);
    }

    public function show($id)
    {
        $conversation = ConversationPrivate::with(['messages.user', 'users'])->findOrFail($id);

        // Check if user is member of the conversation
        if (!$conversation->users->contains(Auth::id())) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($conversation);
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'text' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // 10MB limit
        ]);

        $senderId = Auth::id();
        $receiverId = $request->receiver_id;

        if ($senderId == $receiverId) {
            return response()->json(['message' => 'Cannot send message to yourself'], 400);
        }

        // Find if conversation already exists
        $conversation = ConversationPrivate::whereHas('users', function($q) use ($senderId) {
            $q->where('users.id', $senderId);
        })->whereHas('users', function($q) use ($receiverId) {
            $q->where('users.id', $receiverId);
        })->first();

        if (!$conversation) {
            $conversation = ConversationPrivate::create();
            $conversation->users()->attach([$senderId, $receiverId]);
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('private_messages', 'public');
        }

        $message = MessagePrivate::create([
            'conversation_id' => $conversation->id,
            'user_id' => $senderId,
            'text' => $request->text,
            'file_path' => $filePath,
        ]);

        return response()->json($message->load('user'), 201);
    }
}
