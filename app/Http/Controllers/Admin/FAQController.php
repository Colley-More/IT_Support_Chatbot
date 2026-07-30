<?php

namespace App\Http\Controllers\Admin;

use App\Models\FAQ;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\FAQCategory;

class FAQController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query = FAQ::with('category');

        if ($request->has('search')) {
            $query->where('question', 'like', '%' . $request->search . '%');
        }

        $faqs = $query->paginate(10);
        $categories = FAQCategory::orderBy('name')->get();

        return view('Admin.FAQs.index', compact('faqs', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'category_id' => 'required|exists:f_a_q_categories,id',
            'question' => 'required|string|max:255',
            'answer' => 'required',
            'status' => 'required',
        ]);
        FAQ::create([
            'category_id' => $request->category_id,
            'question' => $request->question,
            'answer' => $request->answer,
            'status' => $request->status,
            'views' => 0,
        ]);
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FAQ $faq)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FAQ $faq)
    {
        //
        $categories = FAQCategory::orderBy('name')->get();
        return view('Admin.FAQs.edit', compact('faq', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FAQ $faq)
    {
        //
        $request->validate([
            'category_id' => 'required|exists:f_a_q_categories,id',
            'question' => 'required',
            'answer' => 'required',
            'status' => 'required',
        ]);
        $faq->update($request->only([
            'category_id',
            'question',
            'answer',
            'status',
        ]));
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FAQ $faq)
    {
        //
        $faq->delete();
        return redirect()->back()->with('success', 'FAQ deleted successfully.');
    }
}
