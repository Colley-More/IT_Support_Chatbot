<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [

        'user_id',

        'agent_id',

        'category_id',

        'title',

        'description',

        'status',

        'priority',

        'metadata',

    ];

    /**
     * Attribute casting.
     */
    protected $casts = [

        'metadata' => 'array',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * User who created the ticket.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Assigned support agent.
     */
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    /**
     * Ticket category.
     */
    public function category()
    {
        return $this->belongsTo(TicketCategory::class, 'category_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Check if ticket is open.
     */
    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    /**
     * Check if ticket is currently being worked on.
     */
    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if ticket has been resolved.
     */
    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }

    /**
     * Check if ticket is closed.
     */
    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }

    /**
     * Human-readable status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {

            'open' => 'Open',

            'in_progress' => 'In Progress',

            'resolved' => 'Resolved',

            'closed' => 'Closed',

            default => 'Unknown',

        };
    }

    /**
     * Bootstrap badge color for status.
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {

            'open' => 'danger',

            'in_progress' => 'warning',

            'resolved' => 'success',

            'closed' => 'secondary',

            default => 'secondary',

        };
    }

    /**
     * Human-readable priority.
     */
    public function getPriorityLabelAttribute(): string
    {
        return ucfirst($this->priority);
    }

    /**
     * Bootstrap badge color for priority.
     */
    public function getPriorityBadgeAttribute(): string
    {
        return match ($this->priority) {

            'low' => 'secondary',

            'normal' => 'primary',

            'high' => 'warning',

            'critical' => 'danger',

            default => 'secondary',

        };
    }
}
