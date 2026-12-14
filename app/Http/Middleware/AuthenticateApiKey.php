<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainTextKey = $request->header('x-api-key');

        if (! is_string($plainTextKey) || $plainTextKey === '') {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $apiKey = ApiKey::with('user')
            ->where('key_hash', hash('sha256', $plainTextKey))
            ->first();

        if (! $apiKey) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $apiKey->forceFill(['last_used_at' => now()])->save();
        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}
