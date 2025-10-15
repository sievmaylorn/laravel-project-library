<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;



class AuthController extends Controller
{
    // ---------------------------
    // Register new user
    // ---------------------------
   public function register(Request $request)
    {
         $fields = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3|confirmed', // 'confirmed' checks password_confirmation field
    ]);


        // Create user with hashed password
        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => bcrypt($fields['password']),
        ]);

        // Create API token
        $token = $user->createToken($request->email)->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201); // 201 = Created
    }


    // ---------------------------
    // Login user
    // ---------------------------
    public function login(Request $request)
    {
        // Validate input
        $fields = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required'
        ]);

        // Find user by email
        $user = User::where('email', $request->email)->first();

        // Check password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.'
            ], 401); // 401 = Unauthorized
        }

        // Create token
        $token = $user->createToken($request->email)->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 200);
    }

    // ---------------------------
    // Logout user (revoke tokens)
    // ---------------------------
    public function logout(Request $request)
    {
        // Revoke all tokens for the authenticated user
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out successfully.'
        ], 200);
    }

    // ---------------------------
    // Update user info
    // ---------------------------
   public function update(Request $request, $id)
{
    $user = User::find($id);
    if (!$user) return response()->json(['message' => 'User not found'], 404);

    if ($request->user()->id !== $user->id) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $fields = $request->validate([
        'name' => 'sometimes|string|max:255',
        'email' => 'sometimes|email|unique:users,email,'.$user->id,
        'password' => 'sometimes|min:3|confirmed',
    ]);

    if (isset($fields['password'])) $fields['password'] = bcrypt($fields['password']);

    $user->update($fields);

    return response()->json([
        'success' => true,
        'message' => 'User updated successfully',
        'user' => $user
    ], 200);
}

// Add this method to AuthController
public function delete(Request $request, $id)
{
    $user = User::find($id);
    
    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    // Only allow the authenticated user to delete their own account
    if ($request->user()->id !== $user->id) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $user->delete();

    return response()->json(['message' => 'User deleted successfully'], 200);
}




}
