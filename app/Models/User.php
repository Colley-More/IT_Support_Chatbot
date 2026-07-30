<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Ticket;
use App\Models\ChatSession;
use App\Models\KnowledgeBaseArticle;
use App\Models\ChatConversation;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [

        'name',

        'email',

        'password',

        'role',

        'avatar',

        'bio',

        'is_active',

        'phone_number',

        'department',

        'last_login_at',

    ];

    /**
     * Hidden attributes
     */
    protected $hidden = [

        'password',

        'remember_token',

    ];

    /**
     * Attribute casting
     */
    protected $casts = [

        'email_verified_at' => 'datetime',

        'password' => 'hashed',

        'is_active' => 'boolean',

        'last_login_at' => 'datetime',

        'phone_number' => 'string',

        'department' => 'string',

    ];

    /*
    |--------------------------------------------------------------------------
    | Role Helpers
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {

            'admin' => 'Administrator',

            'agent' => 'IT Support Agent',

            'user' => 'End User',

            default => 'Unknown',

        };
    }

    public function getRoleBadgeColorAttribute(): string
    {
        return match ($this->role) {

            'admin' => 'danger',

            'agent' => 'warning',

            'user' => 'info',

            default => 'secondary',

        };
    }

    /*
    |--------------------------------------------------------------------------
    | Ticket Relationships
    |--------------------------------------------------------------------------
    */

    // Tickets created by this user
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }

    // Tickets assigned to this support agent
    public function assignedTickets()
    {
        return $this->hasMany(Ticket::class, 'agent_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Chat Relationships
    |--------------------------------------------------------------------------
    */

    public function chatSessions()
    {
        return $this->hasMany(ChatSession::class);
    }

    public function chatConversations()
    {
        return $this->hasMany(ChatConversation::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Knowledge Base Relationships
    |--------------------------------------------------------------------------
    */

    public function knowledgeBaseArticles()
    {
        return $this->hasMany(KnowledgeBaseArticle::class, 'created_by');
    }

    public function knowledgeArticles()
    {
        return $this->knowledgeBaseArticles();
    }
}

