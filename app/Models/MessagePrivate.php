<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessagePrivate extends Model
{
    protected $fillable = [
        "conversation_id",
        "user_id",
        "text",
        "file_path",
        "is_read"
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function conversation(){
        return $this->belongsTo(ConversationPrivate::class);
    }
}
