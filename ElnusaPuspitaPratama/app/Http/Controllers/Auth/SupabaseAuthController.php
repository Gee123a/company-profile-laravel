<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SupabaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SupabaseAuthController extends Controller
{
    public function exchangeSession(Request $request, SupabaseService $supabase): JsonResponse
    {
        $validated = $request->validate([
            'access_token' => 'required|string',
            'name' => 'nullable|string|max:255',
        ]);

        $sbUser = $supabase->verifyAccessToken($validated['access_token']);
        if (!$sbUser) {
            return response()->json([
                'ok' => false,
                'error' => 'Invalid or expired Supabase session.',
            ], 401);
        }

        $email = $sbUser['email'];
        $displayName = $validated['name']
            ?? ($sbUser['user_metadata']['name'] ?? null)
            ?? Str::before($email, '@');

        $attributes = [
            'name' => $displayName,
            'password' => Hash::make(Str::random(32)),
        ];
        if (Schema::hasColumn('users', 'role')) {
            $attributes['role'] = 'admin';
        }

        $user = User::firstOrCreate(['email' => $email], $attributes);

        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json([
            'ok' => true,
            'redirect' => route('admin.dashboard', absolute: false),
            'user' => [
                'email' => $user->email,
                'name' => $user->name,
                'role' => $user->role,
            ],
        ]);
    }
}
