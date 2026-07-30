<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KnowledgeBaseArticle;
use App\Models\KnowledgeBaseCategory;

class KnowledgeBaseController extends Controller
{
    /**
     * Display all published articles.
     */
    public function index(Request $request)
    {
        $articles = KnowledgeBaseArticle::with('category')

            ->where('status', 'published')

            ->when($request->search, function ($query) use ($request) {

                $query->where('title', 'like', '%' . $request->search . '%');

            })

            ->when($request->category, function ($query) use ($request) {

                $query->where('category_id', $request->category);

            })

            ->latest()

            ->paginate(10);

        $categories = KnowledgeBaseCategory::orderBy('name')->get();

        return view('agent.knowledge_base.index', compact(
            'articles',
            'categories'
        ));
    }

    /**
     * Display a single article.
     */
    public function show(KnowledgeBaseArticle $knowledge_base)
    {
        $knowledge_base->increment('views');

        return view('agent.knowledge_base.show', [

            'article' => $knowledge_base

        ]);
    }
}
