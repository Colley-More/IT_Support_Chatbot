<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display all tickets.
     */
    public function index()
    {
        $tickets = Ticket::with([
            'user',
            'agent',
            'category'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'admin.tickets.index',
            compact('tickets')
        );
    }

    /**
     * Show ticket details.
     */
    public function show(Ticket $ticket)
    {
        $ticket->load([
            'user',
            'agent',
            'category'
        ]);

        $agents = User::where('role', 'agent')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.tickets.show',
            compact('ticket', 'agents')
        );
    }

    /**
     * Assign a ticket to an agent.
     */
    public function assignAgent(Request $request, Ticket $ticket)
    {
        $request->validate([

            'agent_id' => 'required|exists:users,id',

        ]);

        $ticket->update([

            'agent_id' => $request->agent_id,

            'status' => 'in_progress',

        ]);

        return back()->with(
            'success',
            'Support agent assigned successfully.'
        );
    }

    /**
     * Update ticket.
     */
    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([

            'status' => 'required|in:open,in_progress,resolved,closed',

            'priority' => 'required|in:low,normal,high,critical',

        ]);

        $ticket->update([

            'status' => $request->status,

            'priority' => $request->priority,

        ]);

        return back()->with(
            'success',
            'Ticket updated successfully.'
        );
    }

    /**
     * Delete ticket.
     */
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()
            ->route('admin.tickets.index')
            ->with(
                'success',
                'Ticket deleted successfully.'
            );
    }
}
