<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionInactivity
{
    private const MAX_INACTIVITY_SECONDS = 1800; // 30 minutos

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && $request->hasSession()) {
            $lastActivity = $request->session()->get('last_activity_at');
            $now = now()->timestamp;

            if ($lastActivity !== null && ($now - (int) $lastActivity) > self::MAX_INACTIVITY_SECONDS) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'message' => 'Tu sesión expiró por inactividad (30 minutos). Por favor inicia sesión nuevamente.',
                        'session_expired' => true,
                        'csrf_token' => csrf_token(),
                    ], 401);
                }

                return redirect('/login');
            }

            $request->session()->put('last_activity_at', $now);
        }

        return $next($request);
    }
}
