<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeBaseArticle;
use App\Models\KnowledgeBaseCategory;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the User Dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'my_total'         => KnowledgeBaseArticle::where('status', 'published')->count(),
            'my_categories'    => KnowledgeBaseCategory::count(),
            'my_tickets'       => Ticket::where('user_id', $user->id)->count(),
            'resolved_tickets' => Ticket::where('user_id', $user->id)->whereIn('status', ['resolved', 'closed'])->count(),
        ];

        $myTickets = Ticket::where('user_id', $user->id)
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        $latestArticles = KnowledgeBaseArticle::with('category')
            ->where('status', 'published')
            ->latest()
            ->take(5)
            ->get();

        $categories = KnowledgeBaseCategory::orderBy('name')->get();

        return view('user.dashboard', compact(
            'user',
            'stats',
            'myTickets',
            'latestArticles',
            'categories'
        ));
    }
}
