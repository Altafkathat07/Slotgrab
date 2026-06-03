<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$roles)
    {
        // dd(auth()->user());
      if (!auth()->check() || !in_array(strtolower(auth()->user()->role), array_map('strtolower', $roles))) {
    return redirect()->route('login')->with('error', 'Unauthorized access.');
}


        return $next($request);
    }

}
