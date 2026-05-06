<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationPrivate extends Model
{
    public function members()
    {
        return $this->hasMany(ConversationMembersPrivate::class, 'conversation_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'conversation_members_privates', 'conversation_id', 'user_id');
    }

    public function messages()
    {
        return $this->hasMany(MessagePrivate::class, 'conversation_id');
    }
}