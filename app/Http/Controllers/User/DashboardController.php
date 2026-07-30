<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\KnowledgeBaseArticle;
use App\Models\KnowledgeBaseCategory;

class DashboardController extends Controller
{
    /**
     * Display the User Dashboard.
     */
    public function index()
    {
        // Logged in user
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Dashboard Statistics
        |--------------------------------------------------------------------------
        */

        $stats = [

            // Knowledge Base Statistics

            'my_total' => KnowledgeBaseArticle::where('status', 'published')->count(),

            'my_categories' => KnowledgeBaseCategory::count(),

            // Sprint 3 Placeholders

            'my_tickets' => 'Coming in Sprint 3',

            'resolved_tickets' => 'Coming in Sprint 3',

        ];

        /*
        |--------------------------------------------------------------------------
        | Sprint 3 Tickets Placeholder
        |--------------------------------------------------------------------------
        */

        $myTickets = collect();

        /*
        |--------------------------------------------------------------------------
        | Latest Knowledge Base Articles
        |--------------------------------------------------------------------------
        */

        $latestArticles = KnowledgeBaseArticle::with('category')
                            ->where('status', 'published')
                            ->latest()
                            ->take(5)
                            ->get();

        /*
        |--------------------------------------------------------------------------
        | Knowledge Base Categories
        |--------------------------------------------------------------------------
        */

        $categories = KnowledgeBaseCategory::orderBy('name')->get();

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view('user.dashboard', compact(

            'user',

            'stats',

            'myTickets',

            'latestArticles',

            'categories'

        ));
    }
}
