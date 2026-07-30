<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FAQ;
use App\Models\FAQCategory;

class FAQController extends Controller
{
    /**
     * Display a listing of published FAQs.
     */
    public function index(Request $request)
    {
        $query = FAQ::where('status', 'published')
                    ->with('category');

        // Search by question
        if ($request->filled('search')) {

            $query->where('question', 'like', '%' . $request->search . '%');

        }

        $faqs = $query->latest()->paginate(10);

        return view('user.faqs.index', compact('faqs'));
    }

    /**
     * Display the selected FAQ.
     */
    public function show(FAQ $faq)
    {
        // Increment the number of views
        $faq->increment('views');

        // Load category relationship
        $faq->load('category');

        return view('user.faqs.show', compact('faq'));
    }
}
