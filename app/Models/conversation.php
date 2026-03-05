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
        "name",
        "supervisor_id",
    ];

    public function supervisor()
    {
        return $this->belongsTo(User::class);
    }

    public function members()
    {
        return $this->hasMany(conversationmembers::class);
    }

    public function messages()
    {
        return $this->hasMany(message::class);
    }

    public function space()
    {
        return $this->hasMany(space::class);
    }
}
