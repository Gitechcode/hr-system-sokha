<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('setup.users', [
            'users' => User::orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults()],
            'role' => ['required', 'in:admin,officer,manager'],
            'job_title' => ['nullable', 'string', 'max:100'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'job_title' => $validated['job_title'] ?? ucfirst($validated['role']),
            'preferred_locale' => 'both',
        ]);

        return back()->with('success', 'User account created successfully!');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,officer,manager'],
            'new_password' => ['nullable', 'string', Password::defaults()],
        ]);

        $updates = ['role' => $validated['role']];
        if (!empty($validated['new_password'])) {
            $updates['password'] = Hash::make($validated['new_password']);
        }
        $user->update($updates);

        return back()->with('success', "Updated user {$user->name}.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'You cannot delete your own logged-in account.']);
        }
        $user->delete();

        return back()->with('success', 'User account deleted.');
    }
}
