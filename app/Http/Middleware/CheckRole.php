<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
   public function handle(Request $request, Closure $next, $role)
{
    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    if (optional($user->role)->name !== $role) {
        return response()->json([
            'status' => false,
            'message' => 'Forbidden Access'
        ], 403);
    }

    return $next($request);
}
}