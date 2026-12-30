<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StageAdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || !Auth::user()->isStageAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized. Stage Admin access required.'], 403);
            }

            if (Auth::check() && Auth::user()->isSuperAdmin()) {
                return redirect()->route('admin.dashboard')->with('error', 'Switch to a Stage Admin account to access the Stage Portal.');
            }

            if (Auth::check() && Auth::user()->isGroupUser()) {
                return redirect()->route('group.dashboard')->with('error', 'Unauthorized access.');
            }

            return redirect()->route('stage.login')->with('error', 'Please login with Stage Admin credentials.');
        }

        return $next($request);
    }
}
