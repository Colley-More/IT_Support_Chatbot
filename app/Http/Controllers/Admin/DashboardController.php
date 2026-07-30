<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use App\Models\FAQCategory;
use App\Models\KnowledgeBaseArticle;
use App\Models\KnowledgeBaseCategory;
use App\Models\Ticket;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Display the Admin Dashboard.
     */
    public function index()
    {
        $stats = [
            'admins'               => User::where('role', 'admin')->count(),
            'agents'               => User::where('role', 'agent')->count(),
            'users'                => User::where('role', 'user')->count(),
            'active_users'         => User::where('is_active', true)->count(),
            'knowledge_articles'   => KnowledgeBaseArticle::count(),
            'knowledge_categories' => KnowledgeBaseCategory::count(),
            'faq_total'            => FAQ::count(),
            'faq_published'        => FAQ::where('status', 'published')->count(),
            'faq_draft'            => FAQ::where('status', 'draft')->count(),
            'faq_views'            => FAQ::sum('views') ?? 0,
            'faq_categories'       => FAQCategory::count(),
            'tickets'              => Ticket::count(),
            'open_tickets'         => Ticket::where('status', 'open')->count(),
            'resolved_tickets'     => Ticket::whereIn('status', ['resolved', 'closed'])->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
