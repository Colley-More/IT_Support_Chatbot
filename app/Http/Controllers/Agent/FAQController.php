<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use App\Models\FAQCategory;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    /**
     * Display a listing of published FAQs.
     */
    public function index(Request $request)
    {
        $faqs = FAQ::with('category')
            ->where('status', 'published')
            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('question', 'like', '%' . $request->search . '%')
                      ->orWhere('answer', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->category, function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->latest()
            ->paginate(10);

        $categories = FAQCategory::orderBy('name')->get();

        return view('agent.FAQs.index', compact('faqs', 'categories'));
    }

    /**
     * Increment the views count of an FAQ asynchronously.
     */
    public function incrementViews(FAQ $faq)
    {
        $faq->increment('views');

        return response()->json([
            'success' => true,
            'views' => $faq->views
        ]);
    }

    public function show(FAQ $faq)
{
    $faq->increment('views');

    return view('agent.faqs.show', compact('faq'));
}
}
