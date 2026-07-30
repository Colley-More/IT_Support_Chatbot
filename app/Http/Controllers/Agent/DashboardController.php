<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeBaseArticle;
use App\Models\KnowledgeBaseCategory;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the Support Agent Dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'published_articles' => KnowledgeBaseArticle::where('status', 'published')->count(),
            'categories'         => KnowledgeBaseCategory::count(),
            'assigned_tickets'   => Ticket::where('agent_id', $user->id)->count(),
            'resolved_tickets'   => Ticket::where('agent_id', $user->id)->whereIn('status', ['resolved', 'closed'])->count(),
        ];

        $latestArticles = KnowledgeBaseArticle::with('category')
            ->where('status', 'published')
            ->latest()
            ->take(5)
            ->get();

        return view('agent.dashboard', compact(
            'user',
            'stats',
            'latestArticles'
        ));
    }
}
