<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display the authenticated user's tickets.
     */
    public function index()
    {
        $tickets = Ticket::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view(
            'user.tickets.index',
            compact('tickets')
        );
    }

    /**
     * Show the create ticket form.
     * Supports AI-generated ticket creation by accepting
     * ?question= from the chatbot.
     */
    public function create(Request $request)
    {
        $question = $request->query('question');

        $categories = TicketCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'user.tickets.create',
            compact(
                'categories',
                'question'
            )
        );
    }

    /**
     * Store a newly created support ticket.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'category_id' => 'required|exists:ticket_categories,id',

            'title' => 'required|string|max:255',

            'description' => 'required|string',

            'priority' => 'required|in:low,normal,high,critical',

        ]);

        Ticket::create([

            'user_id' => Auth::id(),

            'category_id' => $validated['category_id'],

            'title' => $validated['title'],

            'description' => $validated['description'],

            'priority' => $validated['priority'],

            'status' => 'open',

        ]);

        return redirect()
            ->route('user.tickets.index')
            ->with(
                'success',
                'Support ticket submitted successfully.'
            );
    }

    /**
     * Display a single ticket.
     */
    public function show(Ticket $ticket)
    {
        abort_if(
            $ticket->user_id !== Auth::id(),
            403
        );

        return view(
            'user.tickets.show',
            compact('ticket')
        );
    }
}
