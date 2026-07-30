<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter by account status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Latest users first
        $users = $query->latest()
                       ->paginate(10)
                       ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'confirmed',
                'min:8'
            ],

            // Sprint 1:
            // Admin creates only Users and Support Agents.
            'role' => [
                'required',
                Rule::in(['user', 'agent'])
            ],

            'department' => [
                'nullable',
                'string',
                'max:255'
            ],

            'phone_number' => [
                'nullable',
                'string',
                'max:20'
            ],

            'bio' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        // Checkbox handling
        $validated['is_active'] = $request->has('is_active');

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     * Sprint 1: Uses placeholder data for future modules.
     */
    public function show(User $user)
    {
        $stats = [

            'tickets' => 'Coming in Sprint 2',

            'assigned_tickets' => 'Coming in Sprint 2',

            'knowledge_base' => 'Coming in Sprint 2',

            'chat_sessions' => 'Coming in Sprint 2',

        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'confirmed',
                'min:8'
            ],

            // Sprint 1
            'role' => [
                'required',
                Rule::in(['user', 'agent'])
            ],

            'department' => [
                'nullable',
                'string',
                'max:255'
            ],

            'phone_number' => [
                'nullable',
                'string',
                'max:20'
            ],

            'bio' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        // Update password only if entered
        if (!empty($validated['password'])) {

            $validated['password'] = Hash::make($validated['password']);

        } else {

            unset($validated['password']);

        }

        // Active checkbox
        $validated['is_active'] = $request->has('is_active');

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Delete the specified user.
     */
    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === Auth::id()) {

            return back()->with(
                'error',
                'You cannot delete your own account.'
            );

        }

        // Prevent deleting administrators
        if ($user->role === 'admin') {

            return back()->with(
                'error',
                'Administrator accounts cannot be deleted.'
            );

        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'User deleted successfully.'
            );
    }

    /**
     * Activate or deactivate a user.
     */
    public function toggleStatus(User $user)
    {
        // Prevent deactivating yourself
        if ($user->id === Auth::id()) {

            return back()->with(
                'error',
                'You cannot deactivate your own account.'
            );

        }

        // Prevent deactivating administrators
        if ($user->role === 'admin') {

            return back()->with(
                'error',
                'Administrator accounts cannot be deactivated.'
            );

        }

        $user->update([

            'is_active' => !$user->is_active

        ]);

        $status = $user->is_active
            ? 'activated'
            : 'deactivated';

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                "User {$status} successfully."
            );
    }
}
