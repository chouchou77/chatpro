<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class bans extends Model
{
    protected $fillable = [
        "user_id",
        "banned_user_id",
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bannedUser()
    {
        return $this->belongsTo(User::class, "banned_user_id");
    }
}
