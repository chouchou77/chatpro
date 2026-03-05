<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class report extends Model
{
    protected $fillable = [
        "user_id",
        "reported_user_id",
        "reason",
        "description",
        "file_path",
        "status",
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reportedUser()
    {
        return $this->belongsTo(User::class, "reported_user_id");
    }
}
