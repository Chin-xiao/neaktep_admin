<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    /**
     * --- 1. REGISTER ---
     * Creates a new user and returns an access token.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'access_token' => $token,
            'user' => $user
        ], 201);
    }

    /**
     * --- 2. LOGIN ---
     * Verifies credentials and returns an access token.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid credentials'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'access_token' => $token,
            'user' => $user
        ]);
    }

    /**
     * --- 3. GET PROFILE DATA ---
     * Returns the authenticated user's information with full avatar URL.
     */
    public function profile(Request $request)
    {
        $user = $request->user();

        // Dynamically append the full URL for the Flutter frontend
        $user->profile_photo_url = $user->profile_photo_path
            ? asset('storage/' . $user->profile_photo_path)
            : null;

        return response()->json([
            'status' => 'success',
            'data' => $user // Matches Flutter parsing logic
        ]);
    }

    /**
     * --- 4. UPDATE PROFILE (NAME, EMAIL, & AVATAR) ---
     * Handles text and multipart file uploads using Method Spoofing (POST with _method=PUT).
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        // 1. Password Verification
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Incorrect password.'], 403);
        }

        $user->name = $request->name;
        $user->email = $request->email;

        // 2. File Check (Must match the name 'avatar' from Flutter)
        if ($request->hasFile('avatar')) {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->profile_photo_path = $path;
        }

        $user->save();
        // ... return response
    

        // Generate the final URL for the Flutter frontend
        $fullPhotoUrl = $user->profile_photo_path
            ? asset('storage/' . $user->profile_photo_path)
            : null;

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully!',
            'data' => $user,
            'profile_photo_url' => $fullPhotoUrl
        ]);
    }

    /**
     * --- 5. NOTIFICATIONS ---
     * Fetches notifications for the authenticated user.
     */
    public function notifications(Request $request)
    {
        $notifications = $request->user()->notifications()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $notifications
        ]);
    }

    /**
     * --- 6. LOGOUT ---
     * Revokes the current access token.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully'
        ]);
    }
}
