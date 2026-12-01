<?php

namespace App\Http\Middleware;

use App\Models\UserToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (! $plainToken) {
            return response()->json([
                'status' => 'error',
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $hashed = hash('sha256', $plainToken);
        $record = UserToken::with('user')
            ->where('token', $hashed)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();

        if (! $record || ! $record->user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sesi login tidak valid atau sudah berakhir.',
            ], 401);
        }

        Auth::setUser($record->user);
        $request->setUserResolver(fn () => $record->user);

        return $next($request);
    }
}
