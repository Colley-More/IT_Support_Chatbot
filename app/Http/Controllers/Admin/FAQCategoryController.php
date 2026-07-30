<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FAQCategory;
use Illuminate\Http\Request;

class FAQCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = FAQCategory::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->latest()->paginate(10);

        return view('Admin.FAQs_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('Admin.FAQs_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:f_a_q_categories,name',
            'description' => 'nullable|string',
        ]);

        FAQCategory::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        return redirect()
            ->route('admin.faq-categories.index')
            ->with('success', 'FAQ Category created successfully.');
    }

    public function show(FAQCategory $faq_category)
    {
        return view('Admin.FAQs_categories.show', [
            'faqCategory' => $faq_category,
        ]);
    }

    public function edit(FAQCategory $faq_category)
    {
        return view('Admin.FAQs_categories.edit', [
            'faqCategory' => $faq_category,
        ]);
    }

    public function update(Request $request, FAQCategory $faq_category)
    {
        $request->validate([
            'name' => 'required|max:255|unique:f_a_q_categories,name,' . $faq_category->id,
            'description' => 'nullable|string',
        ]);

        $faq_category->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        return redirect()
            ->route('admin.faq-categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(FAQCategory $faq_category)
    {
        $faq_category->delete();

        return redirect()
            ->route('admin.faq-categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
