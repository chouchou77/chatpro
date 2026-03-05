<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\conversation;
use App\Models\message;

class space extends Model
{
    protected $fillable = [
        "name",
        "description",
    ];


    public function conversations()
    {
        return $this->belongsTo(conversation::class);
    }

    public function messages()
    {
        return $this->hasMany(message::class);
    }
}
