<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\conversation;
use App\Models\User;

class conversationmembers extends Model
{
    protected $fillable = [
        "conversation_id",
        "user_id",
    ];

    public function conversation()
    {
        return $this->belongsTo(conversation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
