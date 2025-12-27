<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use Illuminate\Support\Facades\Auth;

class UserApiController extends Controller
{
    /**
     * Get the authenticated user's profile.
     */
    public function profile(Request $request)
    {
        $user = Auth::user();

        return response()->json($user);
    }

    /**
     * Update the authenticated user's profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'profile_image' => 'nullable|string',
        ]);

        $user->update($request->only(['name', 'email', 'profile_image']));

        return response()->json($user);
    }

    /**
     * Display a listing of users (Admin only).
     */
    public function index(Request $request)
    {
        $users = User::paginate(10);

        return response()->json($users);
    }

    /**
     * Display the specified user (Admin only).
     */
    public function show(User $user)
    {
        return response()->json($user);
    }

    /**
     * Update the specified user (Admin only).
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only(['name', 'email']));

        return response()->json($user);
    }

    /**
     * Remove the specified user (Admin only).
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json(['message' => 'User deleted']);
    }
}