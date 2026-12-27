<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Admin screen for user accounts, roles and access. */
class UserController extends Controller
{
    public function index(): View
    {
        return view('users', ['users' => User::orderBy('name')->paginate(20)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        $user = new User(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
        $user->role = $data['role'];
        $user->save();

        return back()->with('ok', 'Account created.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
            'active' => 'required|boolean',
        ]);

        // Stops an admin from locking themselves (and possibly everyone) out.
        if ($user->is($request->user())) {
            return back()->withErrors('You cannot change your own role or access.');
        }

        $user->forceFill($data)->save();

        return back()->with('ok', 'Account updated.');
    }
}
