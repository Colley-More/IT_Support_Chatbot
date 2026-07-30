<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KnowledgeBaseArticle;
use App\Models\KnowledgeBaseCategory;
use App\Models\Embedding;
use App\Services\EmbeddingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class KnowledgeBaseController extends Controller
{
    protected EmbeddingService $embeddingService;

    public function __construct(EmbeddingService $embeddingService)
    {
        $this->embeddingService = $embeddingService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = KnowledgeBaseArticle::with('category', 'author');

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $articles = $query->latest()->paginate(10)->withQueryString();
        $categories = KnowledgeBaseCategory::orderBy('name')->get();

        return view('admin.knowledge_base.index', compact('articles', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = KnowledgeBaseCategory::orderBy('name')->get();
        return view('admin.knowledge_base.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'content'     => 'required|string',
            'category_id' => 'required|exists:knowledge_base_categories,id',
            'summary'     => 'required|string',
            'status'      => 'required|in:draft,published',
        ]);

        // Generate unique slug
        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;
        while (KnowledgeBaseArticle::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $validated['slug']       = $slug;
        if (\Illuminate\Support\Facades\Schema::hasColumn('knowledge_base_articles', 'created_by')) {
            $validated['created_by'] = Auth::id();
        }
        $validated['views']      = 0;

        $article = KnowledgeBaseArticle::create($validated);

        // Sync RAG embeddings if published
        if ($article->status === 'published') {
            $this->syncEmbedding($article);
        }

        return redirect()
            ->route('admin.knowledge-base.index')
            ->with('success', 'Article created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(KnowledgeBaseArticle $knowledge_base)
    {
        $knowledge_base->load('category', 'author');
        return view('admin.knowledge_base.show', [
            'article' => $knowledge_base,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KnowledgeBaseArticle $knowledge_base)
    {
        $categories = KnowledgeBaseCategory::orderBy('name')->get();
        return view('admin.knowledge_base.edit', [
            'article'    => $knowledge_base,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KnowledgeBaseArticle $knowledge_base)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:knowledge_base_categories,id',
            'title'       => 'required|string|max:255',
            'summary'     => 'required|string|max:500',
            'content'     => 'required|string',
            'status'      => 'required|in:draft,published',
        ]);

        // Re-generate slug if title changed
        if ($knowledge_base->title !== $validated['title']) {
            $baseSlug = Str::slug($validated['title']);
            $slug = $baseSlug;
            $counter = 1;
            while (KnowledgeBaseArticle::where('slug', $slug)->where('id', '!=', $knowledge_base->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }

        $knowledge_base->update($validated);

        // Sync RAG embeddings if published
        if ($knowledge_base->status === 'published') {
            $this->syncEmbedding($knowledge_base);
        } else {
            // Remove vector embedding if draft
            Embedding::where('entity_type', 'knowledge_base')
                ->where('entity_id', $knowledge_base->id)
                ->delete();
        }

        return redirect()
            ->route('admin.knowledge-base.index')
            ->with('success', 'Article updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KnowledgeBaseArticle $knowledge_base)
    {
        // Remove associated embedding if present
        Embedding::where('entity_type', 'knowledge_base')
            ->where('entity_id', $knowledge_base->id)
            ->delete();

        $knowledge_base->delete();

        return redirect()
            ->route('admin.knowledge-base.index')
            ->with('success', 'Article deleted successfully.');
    }

    /**
     * Helper to generate & store RAG semantic vector embedding.
     */
    protected function syncEmbedding(KnowledgeBaseArticle $article): void
    {
        try {
            $textToEmbed = "Title: {$article->title}\nSummary: {$article->summary}\nContent: " . strip_tags($article->content);
            $vector = $this->embeddingService->generate($textToEmbed);

            if ($vector && is_array($vector)) {
                Embedding::updateOrCreate(
                    [
                        'entity_type' => 'knowledge_base',
                        'entity_id'   => $article->id,
                    ],
                    [
                        'model'      => 'models/gemini-embedding-2',
                        'dimensions' => count($vector),
                        'embedding'  => $vector,
                    ]
                );
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to sync embedding for KnowledgeBaseArticle ID ' . $article->id . ': ' . $e->getMessage());
        }
    }
}
