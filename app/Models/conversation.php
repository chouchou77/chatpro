<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\conversationmembers;
use App\Models\message;
use App\Models\User;
use App\Models\space;

class conversation extends Model
{
    protected $fillable = [
        "description",
        "name",
    ];

    public function supervisors()
    {
        return $this->belongsToMany(User::class, 'conversation_supervisors');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'conversationmembers');
    }

    public function messages()
    {
        return $this->hasMany(message::class);
    }

    public function spaces()
    {
        return $this->hasMany(space::class);
    }
}
