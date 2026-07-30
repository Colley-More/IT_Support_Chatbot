<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\KnowledgeBaseArticle;
use App\Models\KnowledgeBaseCategory;

class DashboardController extends Controller
{
    /**
     * Display the Support Agent Dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Dashboard Statistics
        $stats = [

            'published_articles' => KnowledgeBaseArticle::where('status', 'published')->count(),

            'categories' => KnowledgeBaseCategory::count(),

            // Sprint 3 placeholders
            'assigned_tickets' => 'Coming in Sprint 3',

            'resolved_tickets' => 'Coming in Sprint 3',

        ];

        // Latest Published Articles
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
