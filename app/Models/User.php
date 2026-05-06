<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'fullname',
        'email',
        'email_verified_at',
        'password',
        "code",
        "status",
        "bantime",
        "role_id",
        "picture",
        "cart",
        "isHaveABadge",
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function supervisedConversations()
    {
        return $this->hasMany(ConversationSupervisors::class);
    }

    public function messages()
    {
        return $this->hasMany(message::class);
    }

    public function spaces()
    {
        return $this->hasMany(space::class);
    }

    public function conversationmembers()
    {
        return $this->hasMany(conversationmembers::class);
    }

    public function reports()
    {
        return $this->hasMany(report::class);
    }

    public function privateConversations()
    {
        return $this->belongsToMany(ConversationPrivate::class, 'conversation_members_privates', 'user_id', 'conversation_id');
    }
}
