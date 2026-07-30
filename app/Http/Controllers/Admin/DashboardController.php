<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\FAQ;
use App\Models\FAQCategory;


class DashboardController extends Controller
{
    /**
     * Display the Admin Dashboard.
     */
    public function index()
{
    $stats = [

        // Users
        'admins' => User::where('role', 'admin')->count(),

        'agents' => User::where('role', 'agent')->count(),

        'users' => User::where('role', 'user')->count(),

        'active_users' => User::where('is_active', true)->count(),

        // Knowledge Base

        'knowledge_articles' => \App\Models\KnowledgeBaseArticle::count(),

        'knowledge_categories' => \App\Models\KnowledgeBaseCategory::count(),



        //FAQS
        'faq_total' => FAQ::count(),
        'faq_published' => FAQ::where('status', 'published')->count(),
        'faq_draft' => FAQ::where('status', 'draft')->count(),
        'faq_views' => FAQ::sum('views') ?? 0,
        'faq_categories' => FAQCategory::count(),

        // Sprint Modules

         'chatbot' => 'Sprint 2',

        'tickets' => 'Sprint 3',

    ];

    return view('admin.dashboard', compact('stats'));
}
}
