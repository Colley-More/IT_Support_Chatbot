<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display tickets assigned to the logged-in agent.
     */
    public function index()
    {
        $tickets = Ticket::with([
                'user',
                'category'
            ])
            ->where('agent_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view(
            'agent.tickets.index',
            compact('tickets')
        );
    }

    /**
     * Display a specific assigned ticket.
     */
    public function show(Ticket $ticket)
    {
        abort_if($ticket->agent_id != Auth::id(), 403);

        $ticket->load([
            'user',
            'category'
        ]);

        return view(
            'agent.tickets.show',
            compact('ticket')
        );
    }

    /**
     * Update ticket status.
     */
    public function update(Request $request, Ticket $ticket)
    {
        abort_if($ticket->agent_id != Auth::id(), 403);

        $request->validate([

            'status' => 'required|in:in_progress,resolved',

        ]);

        $ticket->update([

            'status' => $request->status,

        ]);

        return back()->with(
            'success',
            'Ticket updated successfully.'
        );
    }
}
