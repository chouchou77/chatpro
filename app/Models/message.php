<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\space;
use App\Models\conversation;
class message extends Model
{
    use HasFactory;
    protected $fillable = [
        "conversation_id",
        "user_id",
        "space_id",
        "text",
        "type",
        "file_path",
        "is_read",
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function space()
    {
        return $this->belongsTo(space::class);
    }

    public function conversation()
    {
        return $this->belongsTo(conversation::class);
    }
}
