<?php

namespace App\Http\Controllers;

use App\Models\users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    // Get all users
    public function index()
    {
        return response()->json(users::all());
    }

    // Store a new user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:100',
            'lastName'  => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'phoneNb'   => 'required|string|max:20',
            'password'  => 'required|string|min:6',
            'role_id'   => 'required|integer|exists:roles,id',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = users::create($validated);

        return response()->json($user, 201);
    }

    // Get a single user by ID
    public function show(users $user)
    {
        return response()->json($user);
    }

    // Update a user
    public function update(Request $request, users $user)
    {
        $validated = $request->validate([
            'firstName' => 'sometimes|required|string|max:100',
            'lastName'  => 'sometimes|required|string|max:100',
            'email'     => 'sometimes|required|email|unique:users,email,' . $user->id,
            'phoneNb'   => 'sometimes|required|string|max:20',
            'password'  => 'sometimes|required|string|min:6',
            'role_id'   => 'sometimes|required|integer',
        ]);

        if ($request->has('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return response()->json($user);
    }

    // Delete a user
    public function destroy(users $user)
    {
        $user->delete();

        return response()->json(['message' => 'User deleted successfully.']);
    }
}
