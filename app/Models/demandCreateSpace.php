<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class demandCreateSpace extends Model
{
    protected $fillable = [
        "user_id",
        "conversation_id",
        "name",
        "description",
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
