<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => 'customer',
            'address' => $validated['address'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        $plainToken = $this->issueToken($user, $request->header('User-Agent'));

        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran akun berhasil.',
            'data' => [
                'token' => $plainToken,
                'user' => $this->formatUser($user),
            ],
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email atau password salah.',
            ], 401);
        }

        $plainToken = $this->issueToken($user, $request->header('User-Agent'));

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $plainToken,
                'user' => $this->formatUser($user),
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->formatUser($request->user()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $plainToken = $request->bearerToken();
        if ($plainToken) {
            UserToken::where('token', hash('sha256', $plainToken))->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Logout berhasil.',
        ]);
    }

    private function issueToken(User $user, ?string $deviceName): string
    {
        $plain = Str::random(64);

        UserToken::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $plain),
            'device_name' => $deviceName ? substr($deviceName, 0, 80) : 'web',
            'expires_at' => now()->addDays(30),
        ]);

        return $plain;
    }

    private function formatUser(User $user): array
    {
        return $user->only([
            'id',
            'name',
            'email',
            'phone',
            'role',
            'address',
            'latitude',
            'longitude',
        ]);
    }
}
