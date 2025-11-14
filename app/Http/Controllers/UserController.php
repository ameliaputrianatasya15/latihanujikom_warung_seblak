<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{

    // Index function to display the list of users
    public function index()
    {
        $users = User::all();
        return view('home.user.index', compact('users'));
    }

    // Show the form to create a new user
    public function create()
    {
        return view('home.user.create');
    }

    // Store a new user in the database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:45',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('user.index')->with('success', 'User added successfully!');
    }

    // Show the form to edit an existing user
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('home.user.edit', compact('user'));
    }

    // Update an existing user's data
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|max:45',
            'email' => 'required|email|unique:users,email,' . $id, // Avoid collision with current user's email
            'password' => 'nullable|min:6',
        ]);

        $user = User::findOrFail($id);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Update password if provided
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'User updated successfully!');
    }

    // Delete an existing user
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User deleted successfully!');
    }
}
