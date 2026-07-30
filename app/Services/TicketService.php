<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\User;

class TicketService
{
    /**
     * Get statistics summary for user tickets.
     */
    public function getUserStats(User $user): array
    {
        return [
            'total'    => Ticket::where('user_id', $user->id)->count(),
            'open'     => Ticket::where('user_id', $user->id)->where('status', 'open')->count(),
            'resolved' => Ticket::where('user_id', $user->id)->whereIn('status', ['resolved', 'closed'])->count(),
        ];
    }

    /**
     * Get statistics summary for support agent tickets.
     */
    public function getAgentStats(User $agent): array
    {
        return [
            'assigned' => Ticket::where('agent_id', $agent->id)->count(),
            'open'     => Ticket::where('agent_id', $agent->id)->where('status', 'in_progress')->count(),
            'resolved' => Ticket::where('agent_id', $agent->id)->whereIn('status', ['resolved', 'closed'])->count(),
        ];
    }
}
