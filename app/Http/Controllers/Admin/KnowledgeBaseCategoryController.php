<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KnowledgeBaseCategory;
use Illuminate\Support\Str;

class KnowledgeBaseCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = KnowledgeBaseCategory::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->latest()->paginate(10);

        return view('Admin.Knowledge_base_categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.Knowledge_base_categories.create');
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        KnowledgeBaseCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()
            ->route('admin.knowledge-base-categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(KnowledgeBaseCategory $knowledge_base_category)
    {
        return view(
            'Admin.Knowledge_base_categories.show',
            [
                'category' => $knowledge_base_category
            ]
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KnowledgeBaseCategory $knowledge_base_category)
    {
        return view(
            'Admin.Knowledge_base_categories.edit',
            [
                'category' => $knowledge_base_category
            ]
        );
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, KnowledgeBaseCategory $knowledge_base_category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $knowledge_base_category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()
            ->route('admin.knowledge-base-categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(KnowledgeBaseCategory $knowledge_base_category)
    {
        $knowledge_base_category->delete();

        return redirect()
            ->route('admin.knowledge-base-categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
