<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketCategory;
use Illuminate\Http\Request;

class TicketCategoryController extends Controller
{
    /**
     * Display all categories.
     */
    public function index()
    {
        $categories = TicketCategory::latest()->paginate(10);

        return view(
            'admin.ticket-categories.index',
            compact('categories')
        );
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.ticket-categories.create');
    }

    /**
     * Store category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|string|max:255|unique:ticket_categories,name',

            'description' => 'nullable|string',

            'is_active' => 'nullable|boolean',

        ]);

        TicketCategory::create([

            'name' => $validated['name'],

            'description' => $validated['description'],

            'is_active' => $request->boolean('is_active'),

        ]);

        return redirect()
            ->route('admin.ticket-categories.index')
            ->with('success', 'Ticket category created successfully.');
    }

    /**
     * Display category.
     */
    public function show(TicketCategory $ticketCategory)
    {
        return view(
            'admin.ticket-categories.show',
            compact('ticketCategory')
        );
    }

    /**
     * Edit category.
     */
    public function edit(TicketCategory $ticketCategory)
    {
        return view(
            'admin.ticket-categories.edit',
            compact('ticketCategory')
        );
    }

    /**
     * Update category.
     */
    public function update(Request $request, TicketCategory $ticketCategory)
    {
        $validated = $request->validate([

            'name' => 'required|string|max:255|unique:ticket_categories,name,' . $ticketCategory->id,

            'description' => 'nullable|string',

            'is_active' => 'nullable|boolean',

        ]);

        $ticketCategory->update([

            'name' => $validated['name'],

            'description' => $validated['description'],

            'is_active' => $request->boolean('is_active'),

        ]);

        return redirect()
            ->route('admin.ticket-categories.index')
            ->with('success', 'Ticket category updated successfully.');
    }

    /**
     * Delete category.
     */
    public function destroy(TicketCategory $ticketCategory)
    {
        $ticketCategory->delete();

        return redirect()
            ->route('admin.ticket-categories.index')
            ->with('success', 'Ticket category deleted successfully.');
    }
}
